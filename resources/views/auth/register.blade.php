<x-guest-layout>
    <h6 class="mb-3 text-center fw-bold text-dark">Créer un compte entreprise</h6>

    @if ($errors->any())
        <div class="border-0 alert alert-danger small">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nom complet -->
        <div class="mb-3">
            <label for="name" class="form-label small fw-bold text-secondary">Nom & Prénoms</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-person text-primary"></i></span>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Ex: Kouassi Jean-Marc" class="form-control">
            </div>
        </div>

        <!-- Adresse Email -->
        <div class="mb-3">
            <label for="email" class="form-label small fw-bold text-secondary">Adresse Email</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-envelope text-primary"></i></span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="contact@entreprise.ci" class="form-control">
            </div>
        </div>

        <!-- Mot de passe -->
        <div class="mb-3">
            <label for="password" class="form-label small fw-bold text-secondary">Mot de passe</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-lock text-primary"></i></span>
                <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" class="form-control">
            </div>
        </div>

        <!-- Confirmation du mot de passe -->
        <div class="mb-3">
            <label for="password_confirmation" class="form-label small fw-bold text-secondary">Confirmer le mot de passe</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-shield-check text-primary"></i></span>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" class="form-control">
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-between align-items-center">
            <a href="{{ route('login') }}" class="small text-decoration-none text-muted">
                Déjà inscrit ? <span class="text-primary fw-semibold">Se connecter</span>
            </a>

            <button type="submit" class="px-4 btn btn-primary fw-bold">
                <i class="bi bi-person-plus-fill me-1"></i> S'inscrire
            </button>
        </div>
    </form>
</x-guest-layout>
