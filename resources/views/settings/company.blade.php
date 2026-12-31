@extends('layouts.app')

@section('title', 'Paramètres Entreprise - IvoGestion')

@section('header')
    <h5 class="mb-0 fw-bold text-dark">
        <i class="bi bi-sliders text-indigo me-2"></i>Paramètres Fiscaux, Sociaux & API FNE (DGI)
    </h5>
@endsection

@section('content')
    <form action="{{ route('settings.company.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Section 1 -->
        <div class="mb-4 border-0 shadow-sm card">
            <div class="border-0 card-header bg-light-indigo fw-bold text-indigo">
                1. Identification Légale & Fiscale (Côte d'Ivoire)
            </div>
            <div class="card-body row g-3">
                <div class="col-md-8">
                    <label class="form-label small fw-bold text-secondary">Raison Sociale *</label>
                    <input type="text" name="raison_sociale" value="{{ old('raison_sociale', $company->raison_sociale) }}" required class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Forme Juridique</label>
                    <select name="forme_juridique" class="form-select">
                        @foreach(['SARL', 'SA', 'SAS', 'EI', 'SNC', 'ONG'] as $fj)
                            <option value="{{ $fj }}" @selected($company->forme_juridique === $fj)>{{ $fj }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">N° Compte Contribuable (NCC) *</label>
                    <input type="text" name="ncc" value="{{ old('ncc', $company->ncc) }}" required class="form-control text-uppercase font-monospace">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">RCCM</label>
                    <input type="text" name="rccm" value="{{ old('rccm', $company->rccm) }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Régime d'imposition</label>
                    <select name="regime_imposition" class="form-select">
                        @foreach(['Entreprenant', 'Microentreprise', 'RSI', 'RNI'] as $reg)
                            <option value="{{ $reg }}" @selected($company->regime_imposition === $reg)>{{ $reg }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">N° Employeur CNPS</label>
                    <input type="text" name="numero_cnps" value="{{ old('numero_cnps', $company->numero_cnps) }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Code Fournisseur SIGOMAP</label>
                    <input type="text" name="code_sigomap" value="{{ old('code_sigomap', $company->code_sigomap) }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Centre des Impôts</label>
                    <input type="text" name="centre_impots" value="{{ old('centre_impots', $company->centre_impots) }}" class="form-control">
                </div>
            </div>
        </div>

        <!-- Section 2 -->
        <div class="mb-4 border-0 shadow-sm card">
            <div class="border-0 card-header bg-light-emerald fw-bold text-emerald">
                2. Coordonnées & Références Bancaires
            </div>
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Téléphone</label>
                    <input type="text" name="telephone" value="{{ old('telephone', $company->telephone) }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Email</label>
                    <input type="email" name="email" value="{{ old('email', $company->email) }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Ville / Commune</label>
                    <input type="text" name="ville" value="{{ old('ville', $company->ville) }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Banque</label>
                    <input type="text" name="banque" value="{{ old('banque', $company->banque) }}" class="form-control">
                </div>
                <div class="col-md-8">
                    <label class="form-label small fw-bold text-secondary">RIB (Relevé d'Identité Bancaire)</label>
                    <input type="text" name="rib" value="{{ old('rib', $company->rib) }}" class="form-control font-monospace">
                </div>
            </div>
        </div>

        <!-- Section 3 -->
        <div class="mb-4 border-0 shadow-sm card" x-data="{ testing: false, msg: '', ok: false }">
            <div class="border-0 card-header bg-light-amber fw-bold text-warning">
                3. Facture Normalisée Électronique (API FNE - DGI)
            </div>
            <div class="card-body">
                <div class="mb-3 row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">Environnement</label>
                        <select name="fne_mode" class="form-select">
                            <option value="sandbox" @selected($company->fne_mode === 'sandbox')>Sandbox (Tests DGI)</option>
                            <option value="production" @selected($company->fne_mode === 'production')>Production (Réel)</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-bold text-secondary">Clé API FNE (Token DGI)</label>
                        <input type="text" name="fne_api_key" value="{{ old('fne_api_key', $company->fne_api_key) }}" placeholder="Laissez vide pour simuler en Sandbox" class="form-control font-monospace">
                    </div>
                </div>

                <div class="p-3 rounded d-flex justify-content-between align-items-center bg-light">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="fne_actif" value="1" id="fneActif" @checked($company->fne_actif)>
                        <label class="form-check-label fw-bold text-dark" for="fneActif">Activer la certification FNE automatique</label>
                    </div>

                    <button type="button" class="shadow-sm btn btn-warning btn-sm fw-bold"
                        @click="testing = true; msg = ''; fetch('{{ route('settings.company.test-fne') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' } }).then(r => r.json()).then(d => { testing = false; ok = d.success; msg = d.message; })">
                        <span x-show="!testing"><i class="bi bi-plug-fill me-1"></i>Tester la connexion DGI</span>
                        <span x-show="testing">Test en cours...</span>
                    </button>
                </div>

                <div x-show="msg" x-text="msg" :class="ok ? 'text-success fw-bold mt-2 small' : 'text-danger fw-bold mt-2 small'"></div>
            </div>
        </div>

        <div class="text-end">
            <button type="submit" class="px-4 shadow-sm btn btn-primary fw-bold">
                <i class="bi bi-check-lg me-1"></i> Enregistrer les paramètres
            </button>
        </div>
    </form>
@endsection
