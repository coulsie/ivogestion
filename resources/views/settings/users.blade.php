@extends('layouts.app')

@section('title', 'Utilisateurs & Rôles - IvoGestion')

@section('header')
    <div>
        <h5 class="mb-0 fw-bold text-dark">
            <i class="bi bi-person-gear text-indigo me-2"></i>Équipe & Gestion des Utilisateurs ({{ $company->raison_sociale }})
        </h5>
        <small class="text-muted">Attribuez des accès ciblés : Gérant, Comptable (FNE), RH (Paie) ou Marchés Publics</small>
    </div>
    <button type="button" class="shadow-sm btn btn-primary btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalAddUser">
        <i class="bi bi-person-plus-fill me-1"></i> Nouvel Utilisateur
    </button>
@endsection

@section('content')
    <div class="table-responsive">
        <table class="table align-middle border table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Nom & Fonction</th>
                    <th>Email de connexion</th>
                    <th>Rôle SaaS</th>
                    <th class="text-center">Statut</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    @php
                        $currentRole = $u->roles->where('name', '!=', 'super-admin')->first()?->name ?? 'gerant';
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $u->name }}</div>
                            <small class="text-muted">{{ $u->fonction ?? 'Collaborateur' }}</small>
                        </td>
                        <td class="font-monospace small">{{ $u->email }}</td>
                        <td>
                            <span class="badge bg-primary text-uppercase">{{ $currentRole }}</span>
                            @if($u->hasRole('super-admin'))
                                <span class="badge bg-warning text-dark ms-1">Éditeur</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($u->is_active)
                                <span class="badge bg-success">ACTIF</span>
                            @else
                                <span class="badge bg-danger">INACTIF</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalEditUser{{ $u->id }}">
                                <i class="bi bi-pencil-square me-1"></i> Modifier
                            </button>
                        </td>
                    </tr>

                    <!-- MODALE MODIFICATION UTILISATEUR -->
                    <div class="modal fade" id="modalEditUser{{ $u->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="border-0 shadow modal-content">
                                <div class="text-white modal-header bg-dark">
                                    <h6 class="modal-title fw-bold"><i class="bi bi-pencil-square text-warning me-2"></i>Modifier {{ $u->name }}</h6>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('settings.users.update', $u) }}" method="POST">
                                    @csrf @method('PUT')
                                    <div class="modal-body row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Nom complet *</label>
                                            <input type="text" name="name" value="{{ $u->name }}" required class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Fonction</label>
                                            <input type="text" name="fonction" value="{{ $u->fonction }}" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Email *</label>
                                            <input type="email" name="email" value="{{ $u->email }}" required class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold">Rôle *</label>
                                            <select name="role" class="form-select">
                                                <option value="gerant" @selected($currentRole === 'gerant')>Gérant (Accès complet)</option>
                                                <option value="comptable" @selected($currentRole === 'comptable')>Comptable (Factures FNE & TVA)</option>
                                                <option value="rh" @selected($currentRole === 'rh')>Ressources Humaines (Paie CNPS)</option>
                                                <option value="marches" @selected($currentRole === 'marches')>Chargé des Marchés (SIGOMAP)</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-bold">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                                            <input type="password" name="password" placeholder="••••••••" class="form-control">
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="activeUser{{ $u->id }}" @checked($u->is_active)>
                                                <label class="form-check-label fw-semibold" for="activeUser{{ $u->id }}">Compte actif (autoriser la connexion)</label>
                                            </div>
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

    <!-- MODALE CRÉATION UTILISATEUR -->
    <div class="modal fade" id="modalAddUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="border-0 shadow modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e1b4b, #312e81); color: #fff;">
                    <h6 class="modal-title fw-bold"><i class="bi bi-person-plus-fill text-warning me-2"></i>Ajouter un Collaborateur</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('settings.users.store') }}" method="POST">
                    @csrf
                    <div class="modal-body row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nom & Prénoms *</label>
                            <input type="text" name="name" required class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Fonction / Poste</label>
                            <input type="text" name="fonction" placeholder="Ex: Chef Comptable" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Email de connexion *</label>
                            <input type="email" name="email" required class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Rôle SaaS *</label>
                            <select name="role" class="form-select">
                                <option value="comptable">Comptable (Factures FNE & TVA)</option>
                                <option value="rh">Ressources Humaines (Paie CNPS)</option>
                                <option value="marches">Chargé des Marchés (SIGOMAP)</option>
                                <option value="gerant">Gérant (Accès complet)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Mot de passe initial *</label>
                            <input type="text" name="password" value="IvoGestion2026" required class="form-control font-monospace">
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="px-4 btn btn-primary btn-sm fw-bold">Créer l'utilisateur</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
