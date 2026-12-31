<x-guest-layout>
    <h6 class="mb-3 text-center fw-bold text-dark">Réinitialiser le mot de passe</h6>

    @if ($errors->any())
        <div class="border-0 alert alert-danger small">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Jeton de réinitialisation -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Adresse Email -->
        <div class="mb-3">
            <label for="email" class="form-label small fw-bold text-secondary">Adresse Email</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-envelope text-primary"></i></span>
                <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" class="form-control">
            </div>
        </div>

        <!-- Nouveau mot de passe -->
        <div class="mb-3">
            <label for="password" class="form-label small fw-bold text-secondary">Nouveau mot de passe</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-lock text-primary"></i></span>
                <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" class="form-control">
            </div>
        </div>

        <!-- Confirmation -->
        <div class="mb-3">
            <label for="password_confirmation" class="form-label small fw-bold text-secondary">Confirmer le mot de passe</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-shield-check text-primary"></i></span>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" class="form-control">
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-end">
            <button type="submit" class="px-4 btn btn-primary fw-bold w-100">
                <i class="bi bi-check-circle me-1"></i> Valider le nouveau mot de passe
            </button>
        </div>
    </form>
</x-guest-layout>
