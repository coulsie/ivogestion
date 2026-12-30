<x-app-layout>
    <x-slot name="header">
        <h5 class="mb-0 fw-bold"><i class="bi bi-people me-2 text-primary"></i>Répertoire Clients (FNE : B2B, B2C, B2G, B2F)</h5>
    </x-slot>

    <div class="card border-0 shadow-sm mb-4" x-data="{ typeClient: 'B2B' }">
        <div class="card-header bg-white fw-bold">Ajouter un nouveau client</div>
        <div class="card-body">
            <form action="{{ route('clients.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Catégorie FNE *</label>
                    <select name="type_client" x-model="typeClient" class="form-select">
                        <option value="B2B">B2B (Entreprise CI - NCC requis)</option>
                        <option value="B2C">B2C (Particulier)</option>
                        <option value="B2G">B2G (État / Administration)</option>
                        <option value="B2F">B2F (Client Étranger / Export)</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-bold">Raison Sociale ou Nom Complet *</label>
                    <input type="text" name="nom" required class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">N° Compte Contribuable (NCC) <span x-show="typeClient === 'B2B'" class="text-danger">*</span></label>
                    <input type="text" name="ncc" :required="typeClient === 'B2B'" placeholder="Ex: 2104589A" class="form-control text-uppercase">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Téléphone</label>
                    <input type="text" name="telephone" placeholder="+225 07..." class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Adresse / Ville</label>
                    <input type="text" name="adresse" value="Abidjan" class="form-control">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-circle me-1"></i> Ajouter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Segment</th>
                        <th>Client</th>
                        <th>NCC</th>
                        <th>Contact</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                        <tr>
                            <td><span class="badge bg-primary">{{ $client->type_client }}</span></td>
                            <td class="fw-semibold">{{ $client->nom }}</td>
                            <td class="font-monospace">{{ $client->ncc ?? '—' }}</td>
                            <td class="text-muted small">{{ $client->telephone }} {{ $client->email ? '• '.$client->email : '' }}</td>
                            <td class="text-end">
                                <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce client ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-muted">Aucun client enregistré.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $clients->links() }}</div>
    </div>
</x-app-layout>
