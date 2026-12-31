<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\Billing\Client;
use App\Models\Billing\Invoice;
use App\Models\Billing\Product;
use App\Services\FneApiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('client')->latest()->paginate(15);
        return view('billing.invoices.index', compact('invoices'));
    }

    public function create()
    {
        $clients  = Client::orderBy('nom')->get();
        $products = Product::where('is_active', true)->orderBy('designation')->get();

        $count = Invoice::whereYear('created_at', date('Y'))->count() + 1;
        $nextNumber = 'FAC-' . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        return view('billing.invoices.create', compact('clients', 'products', 'nextNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id'                => 'required|exists:clients,id',
            'numero_interne'           => 'required|string|max:50',
            'date_emission'            => 'required|date',
            'date_echeance'            => 'nullable|date',
            'mode_paiement'            => 'required|string',
            'items'                    => 'required|array|min:1',
            'items.*.designation'      => 'required|string',
            'items.*.quantite'         => 'required|numeric|min:0.01',
            'items.*.prix_unitaire_ht' => 'required|numeric|min:0',
            'items.*.taux_tva'         => 'required|numeric|in:0,9,18',
        ]);

        return DB::transaction(function () use ($request) {
            $totalHt  = 0;
            $totalTva = 0;

            $invoice = Invoice::create([
                'client_id'       => $request->client_id,
                'user_id'         => Auth::id(),
                'numero_interne'  => $request->numero_interne,
                'type_facture'    => 'vente',
                'date_emission'   => $request->date_emission,
                'date_echeance'   => $request->date_echeance,
                'mode_paiement'   => $request->mode_paiement,
                'statut_paiement' => 'impayee',
                'fne_status'      => 'brouillon',
                'notes'           => $request->notes,
            ]);

            foreach ($request->items as $row) {
                $ligneHt  = round($row['quantite'] * $row['prix_unitaire_ht'], 2);
                $ligneTva = round($ligneHt * ($row['taux_tva'] / 100), 2);
                $ligneTtc = $ligneHt + $ligneTva;

                $invoice->items()->create([
                    'product_id'       => $row['product_id'] ?? null,
                    'designation'      => $row['designation'],
                    'quantite'         => $row['quantite'],
                    'prix_unitaire_ht' => $row['prix_unitaire_ht'],
                    'taux_tva'         => $row['taux_tva'],
                    'montant_ht'       => $ligneHt,
                    'montant_tva'      => $ligneTva,
                    'montant_ttc'      => $ligneTtc,
                ]);

                $totalHt  += $ligneHt;
                $totalTva += $ligneTva;
            }

            $invoice->update([
                'total_ht'  => $totalHt,
                'total_tva' => $totalTva,
                'total_ttc' => $totalHt + $totalTva,
            ]);

            return redirect()->route('invoices.show', $invoice)
                ->with('success', 'Facture créée. Vous pouvez maintenant la certifier auprès de la DGI.');
        });
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['client', 'items', 'company']);
        return view('billing.invoices.show', compact('invoice'));
    }

    public function certify(Invoice $invoice, FneApiService $fneService)
    {
        if ($invoice->fne_status === 'certifiee') {
            return back()->with('error', 'Cette facture est déjà certifiée par la DGI.');
        }

        $result = $fneService->certifyInvoice($invoice);

        if ($result['success']) {
            return back()->with('success', $result['message']);
        }

        return back()->with('error', $result['message']);
    }

    public function pdf(Invoice $invoice)
    {
        $invoice->load(['client', 'items', 'company']);

        $qrCodeBase64 = null;
        if ($invoice->fne_status === 'certifiee' && $invoice->fne_token) {
            $qrSvg = QrCode::format('svg')->size(110)->generate($invoice->fne_token);
            $qrCodeBase64 = base64_encode($qrSvg);
        }

        $pdf = Pdf::loadView('billing.invoices.pdf', compact('invoice', 'qrCodeBase64'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream($invoice->numero_interne . '.pdf');
    }

    public function payMobileMoney(Invoice $invoice, \App\Services\MobileMoneyService $momoService)
    {
        if ($invoice->statut_paiement === 'payee') {
            return back()->with('error', 'Cette facture est déjà réglée.');
        }

        $result = $momoService->initiatePayment($invoice);

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        if (!empty($result['simulated'])) {
            return back()->with('success', $result['message']);
        }

        return redirect()->away($result['payment_url']);
    }

    public function cinetpayNotify(Request $request)
    {
        // Webhook appelé automatiquement par CinetPay après validation Wave / OM / MTN
        $transId = $request->input('cpm_trans_id');
        if ($transId && str_starts_with($transId, 'IVO-')) {
            $parts = explode('-', $transId);
            $invoiceId = $parts[1] ?? null;

            if ($invoiceId && $invoice = Invoice::find($invoiceId)) {
                $invoice->update([
                    'montant_paye'    => $invoice->total_ttc,
                    'statut_paiement' => 'payee',
                    'mode_paiement'   => 'mobile_money',
                ]);
            }
        }

        return response()->json(['status' => 'ok']);
    }




}
