@extends('layouts.app')

@section('title', 'Dépenses & Déclaration TVA - IvoGestion')

@section('header')
    <div>
        <h5 class="mb-0 fw-bold text-dark">
            <i class="bi bi-calculator-fill text-orange me-2"></i>Dépenses Fournisseurs & Déclaration TVA (DGI)
        </h5>
        <small class="text-muted">Calcul automatique de la TVA nette à reverser (Collectée − Déductible)</small>
    </div>
    <div class="gap-2 d-flex">
        <form method="GET" action="{{ route('expenses.index') }}" class="gap-1 d-flex">
            <input type="month" name="mois" value="{{ $mois }}" class="form-control form-control-sm" onchange="this.form.submit()">
        </form>
        <button type="button" class="shadow-sm btn btn-primary btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalAddExpense">
            <i class="bi bi-plus-circle me-1"></i> Nouvelle Dépense
        </button>
    </div>
@endsection

@section('content')
    <!-- Synthèse Fiscale TVA Mensuelle -->
    <div class="mb-4 row g-3">
        <div class="col-md-3">
            <div class="p-3 border rounded-3 bg-light-indigo">
                <div class="small fw-bold text-uppercase text-indigo">TVA Collectée (Ventes FNE)</div>
                <div class="fs-4 fw-bold text-dark">{{ number_format($tvaCollectee, 0, ',', ' ') }} <small class="fs-6">FCFA</small></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 border rounded-3 bg-light-emerald">
                <div class="small fw-bold text-uppercase text-emerald">TVA Déductible (Achats)</div>
                <div class="fs-4 fw-bold text-dark">{{ number_format($tvaDeductible, 0, ',', ' ') }} <small class="fs-6">FCFA</small></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 border rounded-3 bg-light-amber">
                <div class="small fw-bold text-uppercase text-warning">TVA Nette à Reverser DGI</div>
                <div class="fs-4 fw-bold text-danger">{{ number_format($tvaNetteAPayer, 0, ',', ' ') }} <small class="fs-6">FCFA</small></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 border rounded-3 bg-light">
                <div class="small fw-bold text-uppercase text-secondary">Crédit de TVA Reportable</div>
                <div class="fs-4 fw-bold text-success">{{ number_format($creditTva, 0, ',', ' ') }} <small class="fs-6">FCFA</small></div>
            </div>
        </div>
    </div>

    <!-- Tableau des dépenses -->
    <div class="table-responsive">
        <table class="table align-middle border table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Date</th>
                    <th>Fournisseur & NCC</th>
                    <th>Réf. Facture FNE</th>
                    <th>Catégorie</th>
                    <th class="text-end">Montant HT</th>
                    <th class="text-end">TVA Déductible</th>
                    <th class="text-end">Total TTC</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $exp)
                    <tr>
                        <td class="small">{{ $exp->date_depense->format('d/m/Y') }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $exp->fournisseur }}</div>
                            @if($exp->ncc_fournisseur) <small class="font-monospace text-muted">NCC: {{ $exp->ncc_fournisseur }}</small> @endif
                        </td>
                        <td class="font-monospace small text-primary">{{ $exp->numero_facture_fne ?? '—' }}</td>
                        <td><span class="border badge bg-light text-dark">{{ $exp->categorie }}</span></td>
                        <td class="text-end">{{ number_format($exp->montant_ht, 0, ',', ' ') }} FCFA</td>
                        <td class="text-end fw-bold text-success">{{ number_format($exp->montant_tva, 0, ',', ' ') }} FCFA</td>
                        <td class="text-end fw-bold">{{ number_format($exp->montant_ttc, 0, ',', ' ') }} FCFA</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-5 text-center text-muted">Aucune dépense enregistrée sur cette période.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- MODALE : Ajouter une Dépense Fournisseur -->
    <div class="modal fade" id="modalAddExpense" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="border-0 shadow modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e1b4b, #312e81); color: #fff;">
                    <h6 class="modal-title fw-bold"><i class="bi bi-receipt text-warning me-2"></i>Enregistrer une Facture Fournisseur</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('expenses.store') }}" method="POST">
                    @csrf
                    <div class="modal-body row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Date facture *</label>
                            <input type="date" name="date_depense" value="{{ date('Y-m-d') }}" required class="form-control">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Fournisseur *</label>
                            <input type="text" name="fournisseur" placeholder="Ex: CIE, SODECI, Orange CI, Fournisseur..." required class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">NCC Fournisseur</label>
                            <input type="text" name="ncc_fournisseur" class="form-control text-uppercase font-monospace">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">N° Facture Normalisée (FNE)</label>
                            <input type="text" name="numero_facture_fne" placeholder="Pour déduction TVA DGI" class="form-control font-monospace">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Catégorie</label>
                            <select name="categorie" class="form-select">
                                <option value="Fournitures & Matériel">Fournitures & Matériel</option>
                                <option value="Loyer & Charges (CIE/SODECI)">Loyer & Charges (CIE/SODECI)</option>
                                <option value="Télécoms & Internet">Télécoms & Internet</option>
                                <option value="Sous-traitance & Prestations">Sous-traitance & Prestations</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Montant Hors Taxes (HT) *</label>
                            <input type="number" min="0" name="montant_ht" required class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Taux TVA *</label>
                            <select name="taux_tva" class="form-select">
                                <option value="18">18 % (TVA Déductible)</option>
                                <option value="9">9 % (TVA Réduite)</option>
                                <option value="0">0 % (Non soumise / Exonérée)</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="px-4 btn btn-primary btn-sm fw-bold">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
