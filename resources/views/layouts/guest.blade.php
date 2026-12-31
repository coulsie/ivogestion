<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>IvoGestion — WILENI & CO TECHNOLOGIE</title>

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
        .guest-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
            overflow: hidden;
        }
        .guest-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            padding: 24px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="guest-card">
        <div class="guest-header">
            <h4 class="mb-1 fw-bold">Ivo<span class="text-warning">Gestion</span></h4>
            <p class="mb-0 opacity-75 small text-light">Suite SaaS Facturation FNE • Paie CNPS • Marchés SIGOMAP</p>
        </div>

        <div class="p-4">
            {{ $slot }}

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
