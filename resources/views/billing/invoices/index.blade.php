@extends('layouts.app')

@section('title', 'Factures FNE - IvoGestion')

@section('header')
    <h5 class="mb-0 fw-bold text-dark">
        <i class="bi bi-receipt-cutoff text-emerald me-2"></i>Factures & Certification FNE (DGI)
    </h5>
    <a href="{{ route('invoices.create') }}" class="shadow-sm btn btn-primary btn-sm fw-semibold">
        <i class="bi bi-plus-lg me-1"></i> Nouvelle Facture
    </a>
@endsection

@section('content')
    <div class="border-0 shadow-sm card">
        <div class="table-responsive">
            <table class="table mb-0 align-middle table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>N° Interne</th>
                        <th>Date</th>
                        <th>Client</th>
                        <th class="text-end">Montant HT</th>
                        <th class="text-end">Total TTC</th>
                        <th class="text-center">Certification DGI</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                        <tr>
                            <td class="fw-bold text-primary">{{ $inv->numero_interne }}</td>
                            <td class="small">{{ $inv->date_emission->format('d/m/Y') }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $inv->client->nom }}</div>
                                <span class="border badge bg-light text-secondary">{{ $inv->client->type_client }}</span>
                            </td>
                            <td class="text-end text-muted">{{ number_format($inv->total_ht, 0, ',', ' ') }} FCFA</td>
                            <td class="text-end fw-bold text-dark">{{ number_format($inv->total_ttc, 0, ',', ' ') }} FCFA</td>
                            <td class="text-center">
                                @if($inv->fne_status === 'certifiee')
                                    <span class="px-3 py-2 badge bg-success rounded-pill">
                                        <i class="bi bi-patch-check-fill me-1"></i>{{ $inv->fne_reference }}
                                    </span>
                                @elseif($inv->fne_status === 'erreur')
                                    <span class="px-3 py-2 badge bg-danger rounded-pill">
                                        <i class="bi bi-exclamation-circle me-1"></i>Erreur FNE
                                    </span>
                                @else
                                    <span class="px-3 py-2 badge bg-warning text-dark rounded-pill">
                                        <i class="bi bi-clock me-1"></i>Brouillon
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('invoices.show', $inv) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                                    <i class="bi bi-eye me-1"></i>Ouvrir
                                </a>
                                <a href="{{ route('invoices.pdf', $inv) }}" target="_blank" class="btn btn-sm btn-outline-dark" title="Imprimer PDF">
                                    <i class="bi bi-file-earmark-pdf-fill text-danger"></i> PDF
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-5 text-center text-muted">
                                <i class="mb-2 opacity-50 bi bi-receipt fs-1 d-block"></i>
                                Aucune facture émise. Cliquez sur <strong>« Nouvelle Facture »</strong> pour commencer.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($invoices->hasPages())
            <div class="bg-white card-footer">{{ $invoices->links() }}</div>
        @endif
    </div>
@endsection
