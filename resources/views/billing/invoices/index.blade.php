<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="bi bi-receipt-cutoff me-2 text-primary"></i>Factures & Certification FNE (DGI)</h5>
            <a href="{{ route('invoices.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Nouvelle Facture</a>
        </div>
    </x-slot>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>N° Interne</th>
                        <th>Date</th>
                        <th>Client</th>
                        <th class="text-end">Total TTC</th>
                        <th class="text-center">Statut FNE (DGI)</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                        <tr>
                            <td class="fw-bold">{{ $inv->numero_interne }}</td>
                            <td>{{ $inv->date_emission->format('d/m/Y') }}</td>
                            <td>{{ $inv->client->nom }} <span class="badge bg-light text-dark border">{{ $inv->client->type_client }}</span></td>
                            <td class="text-end fw-bold">{{ number_format($inv->total_ttc, 0, ',', ' ') }} FCFA</td>
                            <td class="text-center">
                                @if($inv->fne_status === 'certifiee')
                                    <span class="badge bg-success"><i class="bi bi-patch-check-fill me-1"></i>Certifiée ({{ $inv->fne_reference }})</span>
                                @elseif($inv->fne_status === 'erreur')
                                    <span class="badge bg-danger">Erreur FNE</span>
                                @else
                                    <span class="badge bg-warning text-dark">Brouillon</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('invoices.show', $inv) }}" class="btn btn-sm btn-outline-primary">Ouvrir</a>
                                <a href="{{ route('invoices.pdf', $inv) }}" target="_blank" class="btn btn-sm btn-outline-dark"><i class="bi bi-file-pdf"></i> PDF</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Aucune facture émise pour le moment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $invoices->links() }}</div>
    </div>
</x-app-layout>
