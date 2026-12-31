<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion — IvoGestion (WILENI & CO TECHNOLOGIE)</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #1e3a8a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            padding: 28px 24px;
            text-align: center;
        }
        .brand-badge {
            width: 54px;
            height: 54px;
            border-radius: 14px;
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: #fde047;
            margin-bottom: 12px;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.45);
        }
        .btn-login {
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            border: none;
            font-weight: 700;
            padding: 11px;
            border-radius: 10px;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.4);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <div class="brand-badge">
                <i class="bi bi-building-fill-check"></i>
            </div>
            <h4 class="mb-1 fw-bold">Ivo<span class="text-warning">Gestion</span></h4>
            <p class="mb-0 opacity-75 small text-light">Suite SaaS Facturation FNE • Paie CNPS • Marchés SIGOMAP</p>
        </div>

        <div class="p-4">
            @if (session('status'))
                <div class="border-0 alert alert-success small">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="border-0 alert alert-danger small">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-bold text-secondary">Adresse Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope text-primary"></i></span>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@ivogestion.ci" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-bold text-secondary">Mot de passe</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock text-primary"></i></span>
                        <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" class="form-control">
                    </div>
                </div>

                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
                        <label for="remember_me" class="form-check-label small text-muted">Se souvenir de moi</label>
                    </div>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="small text-decoration-none fw-semibold text-primary">
                            Mot de passe oublié ?
                        </a>
                    @endif
                </div>

                <button type="submit" class="text-white btn btn-primary btn-login w-100">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Se connecter à l'espace
                </button>
            </form>

            <!-- Signature Éditeur -->
            <div class="pt-3 mt-4 text-center border-top">
                <div class="text-uppercase text-muted" style="font-size: 0.65rem; letter-spacing: 0.8px;">Logiciel édité & propulsé par</div>
                <div class="mt-1 fw-bold text-dark" style="font-size: 0.82rem;">
                    <i class="bi bi-cpu-fill text-warning me-1"></i>WILENI & CO TECHNOLOGIE
                </div>
                <div class="text-muted" style="font-size: 0.7rem;">Abidjan, Côte d'Ivoire • &copy; {{ date('Y') }}</div>
            </div>
        </div>
    </div>

</body>
</html>
