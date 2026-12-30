<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Facture {{ $invoice->numero_interne }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" class="btn btn-dark btn-sm"><i class="bi bi-printer me-1"></i> Imprimer PDF</a>
                @if($invoice->fne_status !== 'certifiee')
                    <form action="{{ route('invoices.certify', $invoice) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-patch-check me-1"></i> Certifier FNE (DGI)</button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between border-bottom pb-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">{{ $invoice->company->raison_sociale }}</h5>
                    <div class="text-muted small">NCC : {{ $invoice->company->ncc }} • RCCM : {{ $invoice->company->rccm }}</div>
                    <div class="text-muted small">{{ $invoice->company->adresse }} - {{ $invoice->company->ville }}</div>
                </div>
                <div class="text-end">
                    @if($invoice->fne_status === 'certifiee')
                        <span class="badge bg-success fs-6">CERTIFIÉE DGI : {{ $invoice->fne_reference }}</span>
                    @else
                        <span class="badge bg-warning text-dark">BROUILLON NON CERTIFIÉ</span>
                    @endif
                    <div class="text-muted small mt-2">Date d'émission : {{ $invoice->date_emission->format('d/m/Y') }}</div>
                </div>
            </div>

            <div class="bg-light p-3 rounded mb-4">
                <div class="text-uppercase text-muted small fw-bold">Facturé à :</div>
                <div class="fw-bold fs-6">{{ $invoice->client->nom }} ({{ $invoice->client->type_client }})</div>
                @if($invoice->client->ncc) <div class="small">NCC Client : <strong>{{ $invoice->client->ncc }}</strong></div> @endif
                <div class="text-muted small">{{ $invoice->client->telephone }} • {{ $invoice->client->adresse }}</div>
            </div>

            <div class="table-responsive mb-4">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Désignation</th>
                            <th class="text-end">Qté</th>
                            <th class="text-end">PU HT</th>
                            <th class="text-end">TVA</th>
                            <th class="text-end">Total HT</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->items as $item)
                            <tr>
                                <td>{{ $item->designation }}</td>
                                <td class="text-end">{{ $item->quantite }}</td>
                                <td class="text-end">{{ number_format($item->prix_unitaire_ht, 0, ',', ' ') }}</td>
                                <td class="text-end">{{ $item->taux_tva }}%</td>
                                <td class="text-end fw-bold">{{ number_format($item->montant_ht, 0, ',', ' ') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end">
                <div class="col-md-4">
                    <table class="table table-sm">
                        <tr><td>Total HT :</td><td class="text-end">{{ number_format($invoice->total_ht, 0, ',', ' ') }} FCFA</td></tr>
                        <tr><td>Total TVA :</td><td class="text-end">{{ number_format($invoice->total_tva, 0, ',', ' ') }} FCFA</td></tr>
                        <tr class="table-primary fw-bold fs-5"><td>Total TTC :</td><td class="text-end">{{ number_format($invoice->total_ttc, 0, ',', ' ') }} FCFA</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
