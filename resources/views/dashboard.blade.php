@extends('layouts.app')

@section('title', 'Tableau de bord - IvoGestion')

@section('header')
    <h5 class="mb-0 fw-bold text-dark">
        <i class="bi bi-speedometer2 text-indigo me-2"></i>Tableau de bord — {{ Auth::user()->company->raison_sociale ?? 'IvoGestion' }}
    </h5>
    <span class="px-3 py-2 border badge bg-light text-dark">
        <i class="bi bi-calendar3 text-primary me-1"></i> {{ now()->format('d/m/Y') }}
    </span>
@endsection

@section('content')
    <!-- Indicateurs Clés (KPI) -->
    <div class="mb-4 row g-4">
        <div class="col-md-3">
            <div class="border-0 shadow-sm card h-100" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-left: 4px solid #2563eb !important;">
                <div class="card-body">
                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span class="text-uppercase fw-bold small text-primary">Clients Actifs</span>
                        <i class="bi bi-people-fill fs-4 text-primary"></i>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ \App\Models\Billing\Client::count() }}</div>
                    <div class="mt-1 small text-muted">Segments B2B, B2C, B2G, B2F</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="border-0 shadow-sm card h-100" style="background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); border-left: 4px solid #10b981 !important;">
                <div class="card-body">
                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span class="text-uppercase fw-bold small text-success">Factures Certifiées</span>
                        <i class="bi bi-patch-check-fill fs-4 text-success"></i>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ \App\Models\Billing\Invoice::where('fne_status', 'certifiee')->count() }}</div>
                    <div class="mt-1 small text-success fw-semibold">Conformes FNE (DGI)</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="border-0 shadow-sm card h-100" style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border-left: 4px solid #f59e0b !important;">
                <div class="card-body">
                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span class="text-uppercase fw-bold small text-warning">Brouillons FNE</span>
                        <i class="bi bi-hourglass-split fs-4 text-warning"></i>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ \App\Models\Billing\Invoice::where('fne_status', 'brouillon')->count() }}</div>
                    <div class="mt-1 small text-muted">En attente de certification</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="border-0 shadow-sm card h-100" style="background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%); border-left: 4px solid #7c3aed !important;">
                <div class="card-body">
                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span class="text-uppercase fw-bold small" style="color: #7c3aed;">Chiffre d'Affaires TTC</span>
                        <i class="bi bi-cash-coin fs-4" style="color: #7c3aed;"></i>
                    </div>
                    <div class="fs-4 fw-bold text-dark">{{ number_format(\App\Models\Billing\Invoice::sum('total_ttc'), 0, ',', ' ') }} <small class="fs-6">FCFA</small></div>
                    <div class="mt-1 small text-muted">Cumul global facturé</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Raccourcis Rapides -->
    <div class="border-0 shadow-sm card bg-light">
        <div class="gap-3 p-4 card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div>
                <h6 class="mb-1 fw-bold text-dark"><i class="bi bi-lightning-charge-fill text-warning me-1"></i>Actions rapides de facturation</h6>
                <p class="mb-0 text-muted small">Enregistrez vos clients B2B/B2C, émettez vos factures et certifiez-les instantanément auprès de la DGI.</p>
            </div>
            <div class="gap-2 d-flex">
                <a href="{{ route('clients.index') }}" class="btn btn-outline-primary fw-semibold">
                    <i class="bi bi-person-plus me-1"></i> Nouveau Client
                </a>
                <a href="{{ route('invoices.create') }}" class="shadow-sm btn btn-primary fw-semibold">
                    <i class="bi bi-plus-circle me-1"></i> Créer une Facture FNE
                </a>
            </div>
        </div>
    </div>
@endsection
