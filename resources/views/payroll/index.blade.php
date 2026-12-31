@extends('layouts.app')

@section('title', 'Paie & CNPS / ITS - IvoGestion')

@section('header')
    <div>
        <h5 class="mb-0 fw-bold text-dark">
            <i class="bi bi-person-badge-fill text-orange me-2"></i>Paie & Déclarations Sociales (CNPS, ITS, FDFP)
        </h5>
        <small class="text-muted">Conforme à la réforme fiscale ITS & plafonds CNPS Côte d'Ivoire</small>
    </div>
    <button type="button" class="shadow-sm btn btn-primary btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalAddEmployee">
        <i class="bi bi-person-plus-fill me-1"></i> Nouveau Salarié
    </button>
@endsection

@section('content')
    <!-- Indicateurs Paie -->
    <div class="mb-4 row g-3">
        <div class="col-md-4">
            <div class="p-3 border rounded-3 bg-light d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted fw-bold text-uppercase">Effectif Actif</div>
                    <div class="fs-4 fw-bold text-dark">{{ $employees->count() }} <small class="fs-6 text-muted">salariés</small></div>
                </div>
                <i class="opacity-75 bi bi-people fs-2 text-primary"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 border rounded-3 bg-light d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted fw-bold text-uppercase">Masse Salariale Nette</div>
                    <div class="fs-4 fw-bold text-success">{{ number_format($payslips->sum('net_a_payer'), 0, ',', ' ') }} <small class="fs-6">FCFA</small></div>
                </div>
                <i class="opacity-75 bi bi-wallet2 fs-2 text-success"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 border rounded-3 bg-light d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted fw-bold text-uppercase">Charges & Impôts (CNPS+ITS)</div>
                    <div class="fs-4 fw-bold text-danger">{{ number_format($payslips->sum('cnps_salarie') + $payslips->sum('its_retenu') + $payslips->sum('cnps_patronal'), 0, ',', ' ') }} <small class="fs-6">FCFA</small></div>
                </div>
                <i class="opacity-75 bi bi-bank fs-2 text-danger"></i>
            </div>
        </div>
    </div>

    <!-- Onglets -->
    <ul class="mb-3 nav nav-tabs fw-semibold" id="payrollTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="emp-tab" data-bs-toggle="tab" data-bs-target="#emp-pane" type="button">
                <i class="bi bi-person-lines-fill me-1"></i> Personnel ({{ $employees->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="slip-tab" data-bs-toggle="tab" data-bs-target="#slip-pane" type="button">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Bulletins Calculés ({{ $payslips->count() }})
            </button>
        </li>
    </ul>

    <div class="tab-content" id="payrollTabsContent">
        <!-- Onglet 1 : Personnel -->
        <div class="tab-pane fade show active" id="emp-pane" role="tabpanel">
            <div class="table-responsive">
                <table class="table align-middle border table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Matricule</th>
                            <th>Salarié & Poste</th>
                            <th>N° CNPS</th>
                            <th class="text-center">Parts RICF</th>
                            <th class="text-end">Brut Imposable</th>
                            <th class="text-end">Générer Bulletin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $emp)
                            <tr>
                                <td class="fw-bold text-primary font-monospace">{{ $emp->matricule }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $emp->nom_complet }}</div>
                                    <span class="border badge bg-light text-secondary">{{ $emp->type_contrat }}</span>
                                    <small class="text-muted ms-1">{{ $emp->poste }}</small>
                                </td>
                                <td class="font-monospace">{{ $emp->numero_cnps ?? '—' }}</td>
                                <td class="text-center"><span class="badge bg-info text-dark">{{ $emp->parts_fiscales }}</span></td>
                                <td class="text-end fw-bold">{{ number_format($emp->salaire_base + $emp->sursalaire, 0, ',', ' ') }} FCFA</td>
                                <td class="text-end">
                                    <form action="{{ route('payroll.generate', $emp) }}" method="POST" class="gap-1 d-inline-flex">
                                        @csrf
                                        <input type="month" name="periode" value="{{ date('Y-m') }}" class="form-control form-control-sm" style="width: 135px;">
                                        <button type="submit" class="btn btn-sm btn-success fw-semibold">
                                            <i class="bi bi-calculator me-1"></i>Calculer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-5 text-center text-muted">Aucun salarié enregistré. Cliquez sur <strong>« Nouveau Salarié »</strong>.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Onglet 2 : Bulletins -->
        <div class="tab-pane fade" id="slip-pane" role="tabpanel">
            <div class="table-responsive">
                <table class="table align-middle border table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Période</th>
                            <th>Salarié</th>
                            <th class="text-end">Brut Imp.</th>
                            <th class="text-end">Retenues (CNPS+ITS)</th>
                            <th class="text-end">Net à Payer</th>
                            <th class="text-end">Détail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payslips as $slip)
                            <tr>
                                <td class="fw-bold">{{ $slip->periode }}</td>
                                <td class="fw-semibold">{{ $slip->employee->nom_complet }}</td>
                                <td class="text-end">{{ number_format($slip->salaire_brut_imposable, 0, ',', ' ') }} FCFA</td>
                                <td class="text-end text-danger">-{{ number_format($slip->cnps_salarie + $slip->its_retenu, 0, ',', ' ') }} FCFA</td>
                                <td class="text-end fw-bold text-success">{{ number_format($slip->net_a_payer, 0, ',', ' ') }} FCFA</td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalSlip{{ $slip->id }}">
                                        <i class="bi bi-eye me-1"></i>Bulletin
                                    </button>
                                </td>
                            </tr>

                            <!-- Modale Détail Bulletin -->
                            <div class="modal fade" id="modalSlip{{ $slip->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="border-0 shadow modal-content">
                                        <div class="text-white modal-header bg-dark">
                                            <h6 class="modal-title fw-bold">
                                                <i class="bi bi-file-text text-warning me-2"></i>Bulletin de Paie — {{ $slip->periode }}
                                            </h6>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="p-2 mb-3 rounded bg-light">
                                                <div class="fw-bold">{{ $slip->employee->nom_complet }} ({{ $slip->employee->matricule }})</div>
                                                <small class="text-muted">{{ $slip->employee->poste }} • CNPS : {{ $slip->employee->numero_cnps ?? 'N/A' }} • Parts : {{ $slip->employee->parts_fiscales }}</small>
                                            </div>
                                            <table class="table mb-0 table-sm table-bordered">
                                                <tr><td>Salaire Brut Imposable</td><td class="text-end fw-bold">{{ number_format($slip->salaire_brut_imposable, 0, ',', ' ') }} FCFA</td></tr>
                                                <tr><td class="text-danger">Cotisation CNPS Retraite (6,3%)</td><td class="text-end text-danger">-{{ number_format($slip->cnps_salarie, 0, ',', ' ') }} FCFA</td></tr>
                                                <tr><td class="text-danger">Impôt sur Salaires (ITS)</td><td class="text-end text-danger">-{{ number_format($slip->its_retenu, 0, ',', ' ') }} FCFA</td></tr>
                                                <tr><td class="text-success">Prime de Transport (Exonérée)</td><td class="text-end text-success">+{{ number_format($slip->prime_transport, 0, ',', ' ') }} FCFA</td></tr>
                                                <tr class="table-success fw-bold fs-6"><td>NET À PAYER</td><td class="text-end">{{ number_format($slip->net_a_payer, 0, ',', ' ') }} FCFA</td></tr>
                                            </table>
                                            <div class="p-2 mt-3 rounded bg-light small text-muted">
                                                <strong>Charges Patronales :</strong> CNPS ({{ number_format($slip->cnps_patronal, 0, ',', ' ') }} FCFA) + FDFP 1,2% ({{ number_format($slip->fdfp_patronal, 0, ',', ' ') }} FCFA)
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light d-flex justify-content-between">
                                            <a href="{{ route('payroll.pdf', $slip) }}" target="_blank" class="btn btn-dark btn-sm fw-semibold">
                                                <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Imprimer Bulletin PDF
                                            </a>
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Fermer</button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr><td colspan="6" class="py-5 text-center text-muted">Aucun bulletin calculé pour le moment.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODALE : Ajouter un Nouveau Salarié -->
    <div class="modal fade" id="modalAddEmployee" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="border-0 shadow modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #1e1b4b, #312e81); color: #fff;">
                    <h6 class="modal-title fw-bold">
                        <i class="bi bi-person-plus-fill text-warning me-2"></i>Enregistrer un Nouveau Salarié
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('payroll.employees.store') }}" method="POST">
                    @csrf
                    <div class="modal-body row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Matricule *</label>
                            <input type="text" name="matricule" placeholder="EMP-003" required class="form-control font-monospace">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Nom & Prénoms *</label>
                            <input type="text" name="nom_complet" required class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Poste / Fonction *</label>
                            <input type="text" name="poste" required class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">N° CNPS Salarié</label>
                            <input type="text" name="numero_cnps" class="form-control font-monospace">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Type de Contrat</label>
                            <select name="type_contrat" class="form-select">
                                <option value="CDI">CDI</option>
                                <option value="CDD">CDD</option>
                                <option value="Stage">Stage</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Parts Fiscales (RICF)</label>
                            <input type="number" step="0.5" min="1" max="5" name="parts_fiscales" value="1.0" required class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Salaire de Base (FCFA) *</label>
                            <input type="number" min="75000" name="salaire_base" value="250000" required class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Sursalaire (FCFA)</label>
                            <input type="number" min="0" name="sursalaire" value="0" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Prime de Transport (Exonérée &le; 30 000)</label>
                            <input type="number" min="0" name="prime_transport" value="30000" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="px-4 btn btn-primary btn-sm fw-bold">Enregistrer le salarié</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
