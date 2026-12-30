<x-app-layout>
    <x-slot name="header">
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-speedometer2 me-2 text-primary"></i>Tableau de bord — {{ Auth::user()->company->raison_sociale ?? 'IvoGestion' }}</h5>
    </x-slot>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-primary border-4">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase">Clients enregistrés</div>
                    <div class="fs-3 fw-bold text-dark mt-1">{{ \App\Models\Billing\Client::count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-success border-4">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase">Factures certifiées FNE</div>
                    <div class="fs-3 fw-bold text-success mt-1">{{ \App\Models\Billing\Invoice::where('fne_status', 'certifiee')->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-warning border-4">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase">Factures en brouillon</div>
                    <div class="fs-3 fw-bold text-warning mt-1">{{ \App\Models\Billing\Invoice::where('fne_status', 'brouillon')->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm border-start border-info border-4">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase">Chiffre d'affaires TTC</div>
                    <div class="fs-4 fw-bold text-dark mt-1">{{ number_format(\App\Models\Billing\Invoice::sum('total_ttc'), 0, ',', ' ') }} <small class="fs-6">FCFA</small></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h6 class="fw-bold mb-1">Prêt à émettre une facture normalisée DGI ?</h6>
                <p class="text-muted small mb-0">Créez votre facture, certifiez-la auprès de la DGI et imprimez le PDF avec QR Code.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('clients.index') }}" class="btn btn-outline-primary"><i class="bi bi-person-plus me-1"></i> Gérer les clients</a>
                <a href="{{ route('invoices.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Créer une facture</a>
            </div>
        </div>
    </div>
</x-app-layout>
