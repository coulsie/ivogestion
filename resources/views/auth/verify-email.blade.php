<x-guest-layout>
    <div class="mb-3 border-0 alert alert-info small">
        <i class="bi bi-envelope-check-fill me-1"></i>
        Merci pour votre inscription ! Avant de commencer, veuillez vérifier votre adresse email en cliquant sur le lien que nous venons de vous envoyer. Si vous n'avez rien reçu, nous pouvons vous en renvoyer un.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-3 border-0 alert alert-success small">
            <i class="bi bi-check-circle-fill me-1"></i>
            Un nouveau lien de vérification a été envoyé à l'adresse email renseignée lors de l'inscription.
        </div>
    @endif

    <div class="gap-2 mt-4 d-flex justify-content-between align-items-center">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="px-3 btn btn-primary btn-sm fw-bold">
                <i class="bi bi-arrow-repeat me-1"></i> Renvoyer l'email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold">
                <i class="bi bi-box-arrow-right me-1"></i> Déconnexion
            </button>
        </form>
    </div>
</x-guest-layout>
