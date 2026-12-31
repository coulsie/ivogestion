@extends('layouts.app')

@section('title', 'Facture ' . $invoice->numero_interne)

@section('header')
    <div>
        <h5 class="mb-0 fw-bold text-dark">Facture N° {{ $invoice->numero_interne }}</h5>
        <small class="text-muted">Émise le {{ $invoice->date_emission->format('d/m/Y') }}</small>
    </div>
    <div class="gap-2 d-flex">
            <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Liste
            </a>
            <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" class="btn btn-dark btn-sm fw-semibold">
                <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Imprimer PDF
            </a>
            @if($invoice->fne_status !== 'certifiee')
                <form action="{{ route('invoices.certify', $invoice) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="shadow-sm btn btn-success btn-sm fw-bold">
                        <i class="bi bi-patch-check-fill me-1"></i> Certifier FNE (DGI)
                    </button>
                </form>
            @endif

            @if($invoice->statut_paiement !== 'payee')
                <form action="{{ route('invoices.pay-momo', $invoice) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="shadow-sm btn btn-warning btn-sm fw-bold text-dark">
                        <i class="bi bi-phone-fill me-1"></i> Encaisser Mobile Money
                    </button>
                </form>
            @else
                <span class="px-3 py-2 badge bg-primary d-inline-flex align-items-center">
                    <i class="bi bi-check2-all me-1"></i> FACTURE PAYÉE
                </span>
            @endif

    </div>
@endsection

@section('content')
    <!-- Bandeau de statut FNE -->
    @if($invoice->fne_status === 'certifiee')
        <div class="mb-4 border-0 shadow-sm alert alert-success d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-1 fw-bold"><i class="bi bi-patch-check-fill me-2"></i>FACTURE NORMALISÉE CERTIFIÉE PAR LA DGI</h6>
                <div class="small">Référence FNE : <strong>{{ $invoice->fne_reference }}</strong> • Sticker : <strong>{{ $invoice->fne_sticker_id }}</strong> • Certifiée le {{ $invoice->fne_certified_at?->format('d/m/Y à H:i') }}</div>
            </div>
            <span class="px-3 py-2 badge bg-success fs-6">CONFORME FNE</span>
        </div>
    @else
        <div class="mb-4 border-0 shadow-sm alert alert-warning d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-0 fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Brouillon en attente de certification FNE</h6>
                <div class="small">Cliquez sur <strong>« Certifier FNE (DGI) »</strong> pour générer le sticker et le QR Code officiel.</div>
            </div>
        </div>
    @endif

    <!-- Émetteur & Client -->
    <div class="mb-4 row g-4">
        <div class="col-md-6">
            <div class="border-0 shadow-sm card h-100 bg-light">
                <div class="card-body">
                    <div class="mb-1 text-uppercase small fw-bold text-indigo">Émetteur</div>
                    <h6 class="mb-1 fw-bold text-dark">{{ $invoice->company->raison_sociale }}</h6>
                    <div class="small text-muted">NCC : <strong>{{ $invoice->company->ncc }}</strong> • RCCM : {{ $invoice->company->rccm }}</div>
                    <div class="small text-muted">{{ $invoice->company->adresse }} - {{ $invoice->company->ville }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="border-0 shadow-sm card h-100 bg-light">
                <div class="card-body">
                    <div class="mb-1 text-uppercase small fw-bold text-emerald">Facturé à ({{ $invoice->client->type_client }})</div>
                    <h6 class="mb-1 fw-bold text-dark">{{ $invoice->client->nom }}</h6>
                    @if($invoice->client->ncc) <div class="small text-muted">NCC Client : <strong>{{ $invoice->client->ncc }}</strong></div> @endif
                    <div class="small text-muted">{{ $invoice->client->telephone }} • {{ $invoice->client->adresse }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Détail des lignes -->
    <div class="mb-4 table-responsive">
        <table class="table align-middle table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Désignation</th>
                    <th class="text-end">Quantité</th>
                    <th class="text-end">Prix Unitaire HT</th>
                    <th class="text-center">TVA</th>
                    <th class="text-end">Montant HT</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                    <tr>
                        <td class="fw-semibold">{{ $item->designation }}</td>
                        <td class="text-end">{{ number_format($item->quantite, 2, ',', ' ') }}</td>
                        <td class="text-end">{{ number_format($item->prix_unitaire_ht, 0, ',', ' ') }} FCFA</td>
                        <td class="text-center">{{ $item->taux_tva }} %</td>
                        <td class="text-end fw-bold">{{ number_format($item->montant_ht, 0, ',', ' ') }} FCFA</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Totaux -->
    <div class="row justify-content-end">
        <div class="col-md-4">
            <table class="table table-bordered">
                <tr><td class="bg-light fw-semibold">Total HT :</td><td class="text-end fw-bold">{{ number_format($invoice->total_ht, 0, ',', ' ') }} FCFA</td></tr>
                <tr><td class="bg-light fw-semibold">Total TVA :</td><td class="text-end fw-bold">{{ number_format($invoice->total_tva, 0, ',', ' ') }} FCFA</td></tr>
                <tr class="table-primary fs-5 fw-bold"><td>Net à Payer TTC :</td><td class="text-end">{{ number_format($invoice->total_ttc, 0, ',', ' ') }} FCFA</td></tr>
            </table>
        </div>
    </div>
@endsection
