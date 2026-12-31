@extends('layouts.app')

@section('title', 'Super-Admin SaaS - WILENI & CO TECHNOLOGIE')

@section('header')
    <div>
        <h5 class="mb-0 fw-bold text-dark">
            <i class="bi bi-cpu-fill text-indigo me-2"></i>Console Éditeur SaaS — WILENI & CO TECHNOLOGIE
        </h5>
        <small class="text-muted">Gestion des entreprises clientes abonnées à IvoGestion</small>
    </div>
    <button type="button" class="shadow-sm btn btn-primary btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalAddCompany">
        <i class="bi bi-building-add me-1"></i> Nouvel Abonné Entreprise
    </button>
@endsection

@section('content')
    <!-- Indicateurs SaaS -->
    <div class="mb-4 row g-3">
        <div class="col-md-4">
            <div class="p-3 border rounded-3 bg-light-indigo">
                <div class="small fw-bold text-uppercase text-indigo">Entreprises Abonnées</div>
                <div class="fs-3 fw-bold text-dark">{{ $companies->count() }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 border rounded-3 bg-light-emerald">
                <div class="small fw-bold text-uppercase text-emerald">Abonnements Actifs</div>
                <div class="fs-3 fw-bold text-dark">{{ $companies->where('is_active', true)->count() }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 border rounded-3 bg-light-amber">
                <div class="small fw-bold text-uppercase text-warning">Utilisateurs Totaux</div>
                <div class="fs-3 fw-bold text-dark">{{ $companies->sum('users_count') }}</div>
            </div>
        </div>
    </div>

    <!-- Liste des entreprises clientes -->
    <div class="table-responsive">
        <table class="table align-middle border table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Entreprise Cliente</th>
                    <th>NCC / Régime</th>
                    <th>Pack SaaS</th>
                    <th>Expiration</th>
                    <th class="text-center">Statut</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($companies as $comp)
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $comp->raison_sociale }}</div>
                            <small class="text-muted">{{ $comp->ville }} • {{ $comp->users_count }} utilisateur(s)</small>
                        </td>
                        <td>
                            <span class="font-monospace fw-bold text-primary">{{ $comp->ncc }}</span>
                            <span class="border badge bg-light text-dark ms-1">{{ $comp->regime_imposition }}</span>
                        </td>
                        <td><span class="badge bg-indigo text-uppercase" style="background:#4f46e5;">{{ $comp->plan_abonnement }}</span></td>
                        <td class="small">{{ $comp->abonnement_expire_le?->format('d/m/Y') ?? 'Illimité' }}</td>
                        <td class="text-center">
                            @if($comp->is_active)
                                <span class="badge bg-success">ACTIF</span>
                            @else
                                <span class="badge bg-danger">SUSPENDU</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary fw-semibold me-1" data-bs-toggle="modal" data-bs-target="#modalEditComp{{ $comp->id }}">
                                <i class="bi bi-pencil-square"></i> Modifier
                            </button>
                            <form action="{{ route('superadmin.companies.toggle', $comp) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $comp->is_active ? 'btn-outline-danger' : 'btn-outline-success' }} fw-semibold">
                                    {{ $comp->is_active ? 'Suspendre' : 'Activer' }}
                                </button>
                            </form>
                        </td>
                    </tr>

                    <!-- MODALE MODIFICATION ENTREPRISE -->
                    <div class="modal fade" id="modalEditComp{{ $comp->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="border-0 shadow modal-content">
                                <div class="text-white modal-header bg-dark">
                                    <h6 class="modal-title fw-bold"><i class="bi bi-building-gear text-warning me-2"></i>Modifier {{ $comp->raison_sociale }}</h6>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('superadmin.companies.update', $comp) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-body row g-3">
                                        <div class="col-md-8">
                                            <label class="form-label small fw-bold">Raison Sociale *</label>
                                            <input type="text" name="raison_sociale" value="{{ $comp->raison_sociale }}" required class="form-control">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold">NCC *</label>
                                            <input type="text" name="ncc" value="{{ $comp->ncc }}" required class="form-control font-monospace text-uppercase">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Régime Fiscal</label>
                                            <select name="regime_imposition" class="form-select">
                                                @foreach(['Entreprenant', 'Microentreprise', 'RSI', 'RNI'] as $reg)
                                                    <option value="{{ $reg }}" @selected($comp->regime_imposition === $reg)>{{ $reg }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Pack Souscrit</label>
                                            <select name="plan_abonnement" class="form-select">
                                                <option value="essentiel" @selected($comp->plan_abonnement === 'essentiel')>Essentiel</option>
                                                <option value="pro" @selected($comp->plan_abonnement === 'pro')>Pro</option>
                                                <option value="entreprise" @selected($comp->plan_abonnement === 'entreprise')>Entreprise</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Expiration Abonnement</label>
                                            <input type="date" name="abonnement_expire_le" value="{{ $comp->abonnement_expire_le?->format('Y-m-d') }}" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Ville</label>
                                            <input type="text" name="ville" value="{{ $comp->ville }}" class="form-control">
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
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- MODALE : Créer une Nouvelle Entreprise Abonnée + Compte Gérant -->
    <div class="modal fade" id="modalAddCompany" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="border-0 shadow modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e1b4b, #312e81); color: #fff;">
                    <h6 class="modal-title fw-bold">
                        <i class="bi bi-building-add text-warning me-2"></i>Créer un Espace Entreprise Client
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('superadmin.companies.store') }}" method="POST">
                    @csrf
                    <div class="modal-body row g-3">
                        <div class="col-12"><strong class="text-indigo small text-uppercase">1. Informations de l'Entreprise</strong></div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Raison Sociale *</label>
                            <input type="text" name="raison_sociale" required class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">NCC (DGI) *</label>
                            <input type="text" name="ncc" required class="form-control text-uppercase font-monospace">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Régime Fiscal</label>
                            <select name="regime_imposition" class="form-select">
                                <option value="RSI">RSI</option>
                                <option value="RNI">RNI</option>
                                <option value="Microentreprise">Microentreprise</option>
                                <option value="Entreprenant">Entreprenant</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Pack Souscrit</label>
                            <select name="plan_abonnement" class="form-select">
                                <option value="essentiel">Pack Essentiel (Facturation FNE)</option>
                                <option value="pro">Pack Pro (FNE + Paie CNPS)</option>
                                <option value="entreprise" selected>Pack Entreprise (Tout-en-un)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Durée (Mois)</label>
                            <input type="number" name="duree_mois" value="12" min="1" max="36" required class="form-control">
                        </div>

                        <div class="mt-3 col-12"><strong class="text-emerald small text-uppercase">2. Compte Administrateur (Gérant)</strong></div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Nom du Gérant *</label>
                            <input type="text" name="gerant_name" required class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Email de connexion *</label>
                            <input type="email" name="gerant_email" required class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Mot de passe initial *</label>
                            <input type="text" name="gerant_password" value="IvoGestion2026!" required class="form-control font-monospace">
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="px-4 btn btn-primary btn-sm fw-bold">Créer l'espace client</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
