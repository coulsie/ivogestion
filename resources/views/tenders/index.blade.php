@extends('layouts.app')

@section('title', 'Marchés Publics SIGOMAP - IvoGestion')

@section('header')
    <div>
        <h5 class="mb-0 fw-bold text-dark">
            <i class="bi bi-briefcase-fill text-amber me-2"></i>Marchés Publics (SIGOMAP) & Coffre-Fort Administratif
        </h5>
        <small class="text-muted">Suivi des soumissions, cautions et validité des attestations DGI / CNPS</small>
    </div>
    <div class="gap-2 d-flex">
        <button type="button" class="btn btn-outline-primary btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalAddDoc">
            <i class="bi bi-shield-plus me-1"></i> Nouvelle Pièce
        </button>
        <button type="button" class="shadow-sm btn btn-primary btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalAddTender">
            <i class="bi bi-folder-plus me-1"></i> Nouvel Appel d'Offres
        </button>
    </div>
@endsection

@section('content')
    <!-- Section 1 : Coffre-fort Attestations -->
    <div class="mb-4">
        <h6 class="mb-3 fw-bold text-indigo">
            <i class="bi bi-shield-lock-fill me-1"></i>Validité des Pièces Administratives (DGI / CNPS / SIGOMAP)
        </h6>
        <div class="row g-3">
            @forelse($documents as $doc)
                @php
                    $jours = $doc->jours_restants;
                    $cardStyle = $jours < 0
                        ? 'border-danger bg-danger-subtle'
                        : ($jours <= 15 ? 'border-warning bg-warning-subtle' : 'border-success bg-success-subtle');
                @endphp
                <div class="col-md-4">
                    <div class="p-3 rounded-3 border {{ $cardStyle }} h-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="fw-bold text-dark small">{{ $doc->type_piece }}</span>
                            @if($jours < 0)
                                <span class="badge bg-danger">EXPIRÉE</span>
                            @elseif($jours <= 15)
                                <span class="badge bg-warning text-dark">URGENT</span>
                            @else
                                <span class="badge bg-success">VALIDE</span>
                            @endif
                        </div>
                        <div class="mt-1 text-muted small">
                            Réf : <strong class="font-monospace">{{ $doc->numero_piece ?? 'N/A' }}</strong>
                        </div>
                        <div class="mt-2 small fw-semibold">
                            @if($jours < 0)
                                <span class="text-danger">
                                    <i class="bi bi-x-circle-fill me-1"></i>Expirée depuis {{ abs($jours) }} jour(s) ({{ $doc->date_expiration->format('d/m/Y') }})
                                </span>
                            @elseif($jours <= 15)
                                <span class="text-warning">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>Expire dans {{ $jours }} jour(s) ({{ $doc->date_expiration->format('d/m/Y') }})
                                </span>
                            @else
                                <span class="text-success">
                                    <i class="bi bi-check-circle-fill me-1"></i>Valide jusqu'au {{ $doc->date_expiration->format('d/m/Y') }} ({{ $jours }} j)
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="border alert alert-light text-muted small">
                        Aucune attestation administrative enregistrée. Cliquez sur <strong>« Nouvelle Pièce »</strong> pour suivre vos dates d'expiration DGI/CNPS.
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Section 2 : Tableau des Marchés -->
    <h6 class="mb-3 fw-bold text-dark">
        <i class="bi bi-folder-check text-warning me-1"></i>Dossiers d'Appels d'Offres & Marchés ({{ $tenders->count() }})
    </h6>
    <div class="table-responsive">
        <table class="table align-middle border table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Réf. SIGOMAP</th>
                    <th>Autorité Contractante</th>
                    <th>Objet du Marché</th>
                    <th class="text-end">Montant Offre</th>
                    <th>Date Limite</th>
                    <th class="text-center">Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tenders as $t)
                    <tr>
                        <td class="fw-bold text-primary font-monospace">{{ $t->reference_sigomap }}</td>
                        <td class="fw-semibold text-dark">{{ $t->autorite_contractante }}</td>
                        <td class="small">{{ $t->objet }}</td>
                        <td class="text-end fw-bold">{{ number_format($t->montant_offre, 0, ',', ' ') }} FCFA</td>
                        <td class="small">{{ $t->date_limite_depot->format('d/m/Y') }}</td>
                        <td class="text-center">
                            @php
                                $stColor = match($t->statut) {
                                    'attribue' => 'bg-success',
                                    'depose' => 'bg-info text-dark',
                                    'non_retenu' => 'bg-danger',
                                    default => 'bg-warning text-dark',
                                };
                            @endphp
                            <span class="badge {{ $stColor }} px-3 py-1">{{ strtoupper(str_replace('_', ' ', $t->statut)) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-5 text-center text-muted">
                            Aucun appel d'offres enregistré. Cliquez sur <strong>« Nouvel Appel d'Offres »</strong>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- MODALE 1 : Ajouter une Pièce Administrative -->
    <div class="modal fade" id="modalAddDoc" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="border-0 shadow modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e1b4b, #312e81); color: #fff;">
                    <h6 class="modal-title fw-bold">
                        <i class="bi bi-shield-plus text-warning me-2"></i>Ajouter une Pièce Administrative
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('tenders.documents.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Type de document *</label>
                            <select name="type_piece" class="form-select" required>
                                <option value="Attestation de Régularité Fiscale (DGI)">Attestation de Régularité Fiscale (DGI)</option>
                                <option value="Attestation de Mise à Jour CNPS">Attestation de Mise à Jour CNPS</option>
                                <option value="Attestation de Non-Faillite">Attestation de Non-Faillite</option>
                                <option value="Extrait RCCM">Extrait RCCM</option>
                                <option value="Quitus Fiscal">Quitus Fiscal</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Numéro de référence</label>
                            <input type="text" name="numero_piece" placeholder="Ex: DGI-ARF-2026-4412" class="form-control font-monospace">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Date d'expiration *</label>
                            <input type="date" name="date_expiration" required class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="px-4 btn btn-primary btn-sm fw-bold">Enregistrer la pièce</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODALE 2 : Ajouter un Appel d'Offres SIGOMAP -->
    <div class="modal fade" id="modalAddTender" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="border-0 shadow modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e1b4b, #312e81); color: #fff;">
                    <h6 class="modal-title fw-bold">
                        <i class="bi bi-folder-plus text-warning me-2"></i>Nouveau Dossier SIGOMAP
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('tenders.store') }}" method="POST">
                    @csrf
                    <div class="modal-body row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Référence SIGOMAP *</label>
                            <input type="text" name="reference_sigomap" placeholder="AO-2026-..." required class="form-control font-monospace">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Autorité Contractante *</label>
                            <input type="text" name="autorite_contractante" placeholder="Ex: Ministère de la Santé, Mairie de Cocody..." required class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Objet du marché *</label>
                            <input type="text" name="objet" required class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Montant de l'offre (FCFA) *</label>
                            <input type="number" min="0" name="montant_offre" required class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Caution de soumission (FCFA)</label>
                            <input type="number" min="0" name="caution_soumission" value="0" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Date limite de dépôt *</label>
                            <input type="date" name="date_limite_depot" required class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Statut du dossier</label>
                            <select name="statut" class="form-select">
                                <option value="en_preparation">En préparation</option>
                                <option value="depose">Offre déposée</option>
                                <option value="attribue">Marché attribué</option>
                                <option value="non_retenu">Non retenu</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="px-4 btn btn-primary btn-sm fw-bold">Enregistrer le marché</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
