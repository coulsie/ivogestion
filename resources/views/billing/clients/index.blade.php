@extends('layouts.app')

@section('title', 'Clients - IvoGestion')

@section('header')
    <h5 class="mb-0 fw-bold text-dark">
        <i class="bi bi-people-fill text-purple me-2"></i>Répertoire Clients (Segments FNE : B2B, B2C, B2G, B2F)
    </h5>
@endsection

@section('content')
    <!-- Formulaire d'ajout -->
    <div class="mb-4 border-0 shadow-sm card" x-data="{ typeClient: 'B2B' }">
        <div class="border-0 card-header bg-light-indigo fw-bold text-indigo">
            <i class="bi bi-person-plus-fill me-2"></i>Enregistrer un nouveau client
        </div>
        <div class="p-4 card-body">
            <form action="{{ route('clients.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-secondary">Catégorie FNE *</label>
                    <select name="type_client" x-model="typeClient" class="form-select">
                        <option value="B2B">B2B (Entreprise CI - NCC requis)</option>
                        <option value="B2C">B2C (Particulier)</option>
                        <option value="B2G">B2G (État / Administration)</option>
                        <option value="B2F">B2F (Client Étranger / Export)</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-secondary">Raison Sociale ou Nom Complet *</label>
                    <input type="text" name="nom" required placeholder="Ex: SOCIÉTÉ IVOIRIENNE DE..." class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">
                        N° Compte Contribuable (NCC) <span x-show="typeClient === 'B2B'" class="text-danger">*</span>
                    </label>
                    <input type="text" name="ncc" :required="typeClient === 'B2B'" placeholder="Ex: 2104589A" class="form-control text-uppercase font-monospace">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-secondary">Téléphone</label>
                    <input type="text" name="telephone" placeholder="+225 07 00 00 00 00" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-secondary">Email</label>
                    <input type="email" name="email" placeholder="contact@client.ci" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Adresse / Ville</label>
                    <input type="text" name="adresse" value="Abidjan" class="form-control">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 fw-semibold">
                        <i class="bi bi-check-circle me-1"></i> Ajouter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tableau des clients -->
    <div class="border-0 shadow-sm card">
        <div class="table-responsive">
            <table class="table mb-0 align-middle table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Segment</th>
                        <th>Raison Sociale / Nom</th>
                        <th>NCC</th>
                        <th>Contact</th>
                        <th>Localisation</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                        <tr>
                            <td>
                                @php
                                    $badgeColor = match($client->type_client) {
                                        'B2B' => 'bg-primary',
                                        'B2G' => 'bg-warning text-dark',
                                        'B2F' => 'bg-info text-dark',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $badgeColor }} px-2 py-1">{{ $client->type_client }}</span>
                            </td>
                            <td class="fw-bold text-dark">{{ $client->nom }}</td>
                            <td class="font-monospace text-primary fw-semibold">{{ $client->ncc ?? '—' }}</td>
                            <td class="small text-muted">
                                @if($client->telephone) <div><i class="bi bi-telephone me-1"></i>{{ $client->telephone }}</div> @endif
                                @if($client->email) <div><i class="bi bi-envelope me-1"></i>{{ $client->email }}</div> @endif
                            </td>
                            <td class="small text-muted">{{ $client->adresse }}</td>
                            <td class="text-end">
                                <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce client ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-5 text-center text-muted">
                                <i class="mb-2 opacity-50 bi bi-people fs-1 d-block"></i>
                                Aucun client enregistré pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($clients->hasPages())
            <div class="bg-white card-footer">{{ $clients->links() }}</div>
        @endif
    </div>
@endsection
