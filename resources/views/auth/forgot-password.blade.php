<x-guest-layout>
    <div class="mb-3 border-0 alert alert-info small">
        <i class="bi bi-info-circle-fill me-1"></i>
        Mot de passe oublié ? Indiquez votre adresse email pour recevoir un lien de réinitialisation.
    </div>

    @if (session('status'))
        <div class="mb-3 border-0 alert alert-success small">
            <i class="bi bi-check-circle-fill me-1"></i>{{ session('status') }}
        </div>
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

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label small fw-bold text-secondary">Adresse Email</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-envelope text-primary"></i></span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@ivogestion.ci" class="form-control">
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-between align-items-center">
            <a href="{{ route('login') }}" class="small text-decoration-none text-muted">
                <i class="bi bi-arrow-left me-1"></i> Retour à la connexion
            </a>
            <button type="submit" class="px-3 btn btn-primary fw-bold">
                <i class="bi bi-send me-1"></i> Envoyer le lien
            </button>
        </div>
    </form>
</x-guest-layout>
