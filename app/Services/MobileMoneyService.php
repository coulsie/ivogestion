<?php

namespace App\Services;

use App\Models\Billing\Invoice;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MobileMoneyService
{
    public function initiatePayment(Invoice $invoice): array
    {
        $amount = (int) round($invoice->reste_a_payer);

        if ($amount < 100) {
            return ['success' => false, 'message' => 'Le montant à payer doit être supérieur à 100 FCFA.'];
        }

        $transactionId = 'IVO-' . $invoice->id . '-' . strtoupper(Str::random(6));

        // Mode simulation locale si les clés CinetPay ne sont pas encore configurées
        if (empty(env('CINETPAY_API_KEY')) || env('CINETPAY_API_KEY') === 'votre_cle_api_cinetpay') {
            $invoice->update([
                'montant_paye'    => $invoice->total_ttc,
                'statut_paiement' => 'payee',
                'mode_paiement'   => 'mobile_money',
            ]);

            return [
                'success'     => true,
                'simulated'   => true,
                'message'     => "Paiement Mobile Money simulé avec succès (Réf : {$transactionId}). Facture soldée.",
            ];
        }

        try {
            $payload = [
                'apikey'         => env('CINETPAY_API_KEY'),
                'site_id'        => env('CINETPAY_SITE_ID'),
                'transaction_id' => $transactionId,
                'amount'         => $amount,
                'currency'       => 'XOF',
                'description'    => "Règlement Facture {$invoice->numero_interne} - {$invoice->company->raison_sociale}",
                'notify_url'     => route('payments.cinetpay.notify'),
                'return_url'     => route('invoices.show', $invoice),
                'channels'       => 'MOBILE_MONEY',
                'customer_name'  => $invoice->client->nom,
                'customer_phone_number' => $invoice->client->telephone ?? '+2250700000000',
            ];

            $response = Http::acceptJson()->post(env('CINETPAY_BASE_URL'), $payload);

            if ($response->successful() && $response->json('code') === '201') {
                return [
                    'success'     => true,
                    'simulated'   => false,
                    'payment_url' => $response->json('data.payment_url'),
                ];
            }

            return [
                'success' => false,
                'message' => $response->json('message') ?? 'Erreur lors de l\'initialisation CinetPay.',
            ];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Erreur réseau Mobile Money : ' . $e->getMessage()];
        }
    }
}
