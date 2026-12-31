<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', Auth::user()->company->raison_sociale ?? 'IvoGestion')</title>

    <!-- Chargement local de Bootstrap 5, Bootstrap Icons & Alpine.js via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-size: .875rem;
            padding-top: 60px;
            background-color: #f1f5f9;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        /* Navbar Haute Moderne avec Dégradé Indigo / Bleu Nuit */
        .navbar-custom {
            height: 60px;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #1e3a8a 100%);
            box-shadow: 0 4px 15px rgba(30, 27, 75, 0.25);
        }
        .navbar-brand {
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            background: rgba(255, 255, 255, 0.08);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.2s;
        }
        .navbar-brand:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        /* Menu Latéral Propre & Coloré */
        .sidebar {
            position: fixed;
            top: 60px;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 16px 0 24px 0;
            background-color: #ffffff !important;
            box-shadow: 4px 0 24px rgba(15, 23, 42, 0.05);
            overflow-y: auto;
        }

        /* Barre de défilement fine pour le menu */
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 10px;
        }

        .sidebar .nav-link {
            font-weight: 600;
            color: #475569;
            padding: 0.65rem 1.1rem;
            margin: 3px 10px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            transition: all 0.2s ease-in-out;
        }
        .sidebar .nav-link i {
            font-size: 1.15rem;
            margin-right: 10px;
            transition: transform 0.2s, color 0.2s;
        }
        .sidebar .nav-link:hover {
            color: #2563eb;
            background-color: #eff6ff;
            transform: translateX(3px);
        }
        .sidebar .nav-link:hover i {
            transform: scale(1.12);
        }

        /* État Actif Éclatant (Dégradé Bleu Royal / Indigo) */
        .sidebar .nav-link.active {
            color: #ffffff !important;
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
            font-weight: 700;
        }
        .sidebar .nav-link.active i {
            color: #fde047 !important;
        }

        /* Titres de sections thématiques (Headings) */
        .sidebar-heading {
            font-size: 0.72rem;
            letter-spacing: 0.8px;
            font-weight: 800;
            text-transform: uppercase;
            padding: 0.5rem 1rem;
            margin: 1.2rem 10px 0.4rem 10px;
            border-radius: 8px;
            border-left: 4px solid currentColor;
        }

        /* Arrière-plans et couleurs thématiques par pôle */
        .bg-light-indigo  { background-color: #eef2ff; color: #4338ca !important; }
        .bg-light-amber   { background-color: #fef3c7; color: #b45309 !important; }
        .bg-light-emerald { background-color: #d1fae5; color: #047857 !important; }
        .bg-light-pink    { background-color: #fce7f3; color: #be185d !important; }
        .bg-light-slate   { background-color: #f1f5f9; color: #334155 !important; }

        /* Bouton de déconnexion */
        .bg-light-danger { background-color: #fee2e2; color: #b91c1c !important; transition: all 0.2s; }
        .bg-light-danger:hover { background-color: #fecaca !important; color: #991b1b !important; }

        /* Palette d'icônes individuelles */
        .text-indigo  { color: #4f46e5 !important; }
        .text-teal    { color: #0d9488 !important; }
        .text-purple  { color: #7c3aed !important; }
        .text-orange  { color: #ea580c !important; }
        .text-emerald { color: #10b981 !important; }

        /* Conteneur principal */
        main {
            padding-top: 24px;
            padding-bottom: 40px;
        }
        .main-card-container {
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
            padding: 24px;
            min-height: 82vh;
        }
    </style>
    @stack('styles')
</head>

<body>

    <!-- Barre supérieure -->
    <header class="p-0 navbar navbar-dark fixed-top navbar-custom flex-md-nowrap">
        <a class="px-3 text-white navbar-brand col-md-3 col-lg-2 me-0 text-truncate" href="{{ route('dashboard') }}" title="{{ Auth::user()->company->raison_sociale ?? 'IvoGestion' }}">
            @if(!empty(Auth::user()->company?->logo_path))
                <img src="{{ asset('storage/' . Auth::user()->company->logo_path) }}" alt="Logo" class="p-1 bg-white rounded me-2" style="height: 34px; width: 34px; object-fit: contain;">
            @else
                <i class="bi bi-building-fill-check text-warning me-2 fs-4"></i>
            @endif
            <span class="text-truncate">{{ strtoupper(Auth::user()->company->sigle ?? 'IVOGESTION') }}</span>
        </a>

        <!-- Bouton menu mobile -->
        <button class="border-0 navbar-toggler position-absolute d-md-none collapsed me-2" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Menu" style="right: 140px;">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Infos fiscales & Profil utilisateur à droite -->
        <div class="gap-3 d-flex align-items-center ms-auto pe-3">
            @if(Auth::user()->company)
                <span class="px-3 py-2 bg-white shadow-sm badge text-dark rounded-pill d-none d-sm-inline-block">
                    <i class="bi bi-shield-check text-success me-1"></i> NCC : <strong>{{ Auth::user()->company->ncc }}</strong>
                </span>
            @endif

            <div class="dropdown">
                <button class="px-3 btn btn-sm btn-outline-light dropdown-toggle fw-semibold rounded-pill" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle text-warning me-1"></i> {{ Auth::user()->name }}
                </button>
                <ul class="border-0 shadow dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2 text-indigo"></i>Mon Profil</a></li>
                    <li><a class="dropdown-item" href="{{ route('settings.company.edit') }}"><i class="bi bi-building me-2 text-emerald"></i>Fiche Entreprise</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger fw-semibold">
                                <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <div class="container-fluid">
        <div class="row">
            <!-- Menu Latéral -->
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky">

                    <div class="mt-1 sidebar-heading bg-light-indigo">Pilotage</div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 text-indigo"></i> Tableau de bord
                            </a>
                        </li>
                    </ul>

                    <div class="sidebar-heading bg-light-emerald">Facturation & FNE (DGI)</div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('invoices.index') || request()->routeIs('invoices.show') ? 'active' : '' }}" href="{{ route('invoices.index') }}">
                                <i class="bi bi-receipt-cutoff text-emerald"></i> Factures FNE
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('invoices.create') ? 'active' : '' }}" href="{{ route('invoices.create') }}">
                                <i class="bi bi-plus-circle-fill text-teal"></i> Nouvelle facture
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}" href="{{ route('clients.index') }}">
                                <i class="bi bi-people-fill text-purple"></i> Clients (B2B / B2C)
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}" href="{{ route('expenses.index') }}">
                                <i class="bi bi-calculator-fill text-orange"></i> Dépenses & TVA DGI
                            </a>
                        </li>

                    </ul>

                    <div class="sidebar-heading bg-light-amber">Paie & Marchés</div>
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('payroll.*') ? 'active' : '' }}" href="{{ route('payroll.index') }}">
                                    <i class="bi bi-person-badge-fill text-orange"></i> Paie & CNPS / ITS
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('tenders.*') ? 'active' : '' }}" href="{{ route('tenders.index') }}">
                                    <i class="bi bi-briefcase-fill text-amber"></i> Marchés SIGOMAP
                                </a>
                            </li>
                        </ul>

                    <div class="sidebar-heading bg-light-slate">Configuration</div>
                    <ul class="nav flex-column">

                        @role('super-admin')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('superadmin.*') ? 'active' : '' }}" href="{{ route('superadmin.companies.index') }}">
                                    <i class="bi bi-cpu-fill text-warning"></i> Abonnés SaaS (Éditeur)
                                </a>
                            </li>
                        @endrole

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('settings.company.*') ? 'active' : '' }}" href="{{ route('settings.company.edit') }}">
                                <i class="bi bi-sliders text-indigo"></i> Entreprise & API FNE
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('settings.users.*') ? 'active' : '' }}" href="{{ route('settings.users.index') }}">
                                <i class="bi bi-people-fill text-teal"></i> Utilisateurs & Rôles
                            </a>
                        </li>

                        <li class="px-2 mt-3 nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="px-3 py-2 border-0 btn bg-light-danger w-100 fw-bold text-start d-flex align-items-center rounded-3">
                                    <i class="bi bi-box-arrow-right me-2 fs-5"></i> Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>

                    <div class="p-3 mx-2 mt-4 text-center rounded-3" style="background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%); border: 1px solid #e2e8f0;">
                        <div class="text-uppercase text-muted" style="font-size: 0.65rem; letter-spacing: 0.8px;">Édité & Propulsé par</div>
                        <div class="mt-1 fw-bold text-indigo" style="font-size: 0.8rem;">
                            <i class="bi bi-cpu-fill text-warning me-1"></i>WILENI & CO TECHNOLOGIE
                        </div>
                        <div class="text-muted" style="font-size: 0.68rem;">Abidjan, Côte d'Ivoire</div>
                    </div>


                </div>
            </nav>

            <!-- Contenu Principal -->
                       <!-- Contenu Principal -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="main-card-container">
                    @hasSection('header')
                        <div class="flex-wrap pb-3 mb-4 d-flex justify-content-between flex-md-nowrap align-items-center border-bottom">
                            @yield('header')
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="border-0 shadow-sm alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="border-0 shadow-sm alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="border-0 shadow-sm alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>

                <!-- Pied de page Éditeur -->
                <footer class="pb-2 mt-4 text-center text-muted small">
                    &copy; {{ date('Y') }} <strong>IvoGestion</strong> — Solution éditée par <strong>WILENI & CO TECHNOLOGIE</strong> (Côte d'Ivoire). Tous droits réservés.
                </footer>
                       </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
