<x-guest-layout>
    <div class="mb-3 border-0 alert alert-warning small">
        <i class="bi bi-shield-lock-fill me-1"></i>
        Zone sécurisée : veuillez confirmer votre mot de passe avant de continuer.
    </div>

    @if ($errors->any())
        <div class="border-0 alert alert-danger small">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-3">
            <label for="password" class="form-label small fw-bold text-secondary">Mot de passe</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-lock text-primary"></i></span>
                <input id="password" type="password" name="password" required autocomplete="current-password" class="form-control">
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-end">
            <button type="submit" class="px-4 btn btn-primary fw-bold">
                <i class="bi bi-check-circle me-1"></i> Confirmer
            </button>
        </div>
    </form>
</x-guest-layout>
