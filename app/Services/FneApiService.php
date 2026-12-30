<?php

namespace App\Services;

use App\Models\Billing\Invoice;
use App\Models\Core\Company;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class FneApiService
{
    protected function getEndpoint(Company $company): string
    {
        return $company->fne_mode === 'production'
            ? env('FNE_PROD_URL', 'https://dgi.gouv.ci')
            : env('FNE_SANDBOX_URL', 'https://dgi.gouv.ci');
    }

    /**
     * Teste la connexion avec le serveur FNE de la DGI
     */
    public function testConnection(Company $company): array
    {
        if (empty($company->fne_api_key)) {
            return [
                'success' => false,
                'message' => 'Veuillez renseigner votre clé API FNE délivrée par la DGI.',
            ];
        }

        $url = $this->getEndpoint($company);

        try {
            $response = Http::withToken($company->fne_api_key)
                ->acceptJson()
                ->timeout(10)
                ->get($url);

            if ($response->status() !== 401 && $response->status() !== 403 && $response->status() < 500) {
                return [
                    'success' => true,
                    'message' => "Connexion réussie au serveur FNE ({$company->fne_mode}).",
                ];
            }

            return [
                'success' => false,
                'message' => "Clé API rejetée par la DGI (Code HTTP : {$response->status()}).",
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => "Impossible de joindre le serveur FNE : " . $e->getMessage(),
            ];
        }
    }

    /**
     * Certifie une facture auprès de la DGI et récupère le sticker / QR Code
     */
    public function certifyInvoice(Invoice $invoice): array
    {
        $company = $invoice->company;
        $client  = $invoice->client;

        // Vérification obligatoire du NCC pour les clients B2B en Côte d'Ivoire
        if ($client->type_client === 'B2B' && empty($client->ncc)) {
            return [
                'success' => false,
                'message' => 'Le Numéro de Compte Contribuable (NCC) du client est obligatoire pour une facture B2B.',
            ];
        }

        $payload = [
            'invoiceType'       => $invoice->type_facture === 'avoir' ? 'credit_note' : 'sale',
            'paymentMethod'     => $this->mapPaymentMethod($invoice->mode_paiement),
            'template'          => $client->type_client, // B2B, B2C, B2G, B2F
            'clientNcc'         => $client->ncc,
            'clientCompanyName' => $client->nom,
            'clientPhone'       => $client->telephone ?? '',
            'clientEmail'       => $client->email ?? '',
            'items'             => $invoice->items->map(function ($item) {
                return [
                    'reference'   => $item->product?->reference ?? 'ART-' . $item->id,
                    'description' => $item->designation,
                    'quantity'    => (float) $item->quantite,
                    'amount'      => (float) $item->prix_unitaire_ht,
                    'discount'    => (float) $item->remise_pourcent,
                    'taxes'       => [$this->mapTaxCode((float) $item->taux_tva)],
                ];
            })->toArray(),
        ];

        // Mode démonstration locale si aucune clé API n'est encore saisie en Sandbox
        if ($company->fne_mode === 'sandbox' && empty($company->fne_api_key)) {
            $fakeRef = 'FNE-CI-' . date('Y') . '-' . strtoupper(Str::random(8));
            $fakeUrl = "https://dgi.gouv.ci{$fakeRef}";

            $invoice->update([
                'fne_status'       => 'certifiee',
                'fne_reference'    => $fakeRef,
                'fne_sticker_id'   => 'STK-' . rand(100000, 999999),
                'fne_token'        => $fakeUrl,
                'fne_certified_at' => now(),
                'fne_error_message'=> null,
            ]);

            return [
                'success' => true,
                'message' => "Facture certifiée en mode simulation Sandbox ({$fakeRef}).",
            ];
        }

        try {
            $response = Http::withToken($company->fne_api_key)
                ->acceptJson()
                ->timeout(15)
                ->post($this->getEndpoint($company), $payload);

            if ($response->successful()) {
                $data = $response->json();

                $invoice->update([
                    'fne_status'       => 'certifiee',
                    'fne_reference'    => $data['reference'] ?? null,
                    'fne_sticker_id'   => $data['stickerId'] ?? null,
                    'fne_token'        => $data['token'] ?? null,
                    'fne_certified_at' => now(),
                    'fne_error_message'=> null,
                ]);

                return [
                    'success' => true,
                    'message' => 'Facture certifiée avec succès par la DGI.',
                ];
            }

            $errorMsg = $response->json('message') ?? 'Erreur lors de la certification FNE.';
            $invoice->update([
                'fne_status'        => 'erreur',
                'fne_error_message' => $errorMsg,
            ]);

            return ['success' => false, 'message' => $errorMsg];
        } catch (Exception $e) {
            $invoice->update([
                'fne_status'        => 'erreur',
                'fne_error_message' => $e->getMessage(),
            ]);

            return ['success' => false, 'message' => 'Erreur réseau : ' . $e->getMessage()];
        }
    }

    protected function mapPaymentMethod(string $method): string
    {
        return match ($method) {
            'especes'      => 'cash',
            'mobile_money' => 'mobile-money',
            'cheque'       => 'check',
            'carte'        => 'card',
            default        => 'transfer',
        };
    }

    protected function mapTaxCode(float $rate): string
    {
        return match ($rate) {
            18.0    => 'TVA',
            9.0     => 'TVA_RED',
            default => 'TVA_EXO',
        };
    }
}
