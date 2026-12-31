@extends('layouts.app')

@section('title', 'Mon Profil - IvoGestion')

@section('header')
    <h5 class="mb-0 fw-bold text-dark">
        <i class="bi bi-person-circle text-indigo me-2"></i>Mon Profil Utilisateur
    </h5>
@endsection

@section('content')
    <div class="row g-4">
        <div class="col-md-6">
            <div class="border-0 shadow-sm card">
                <div class="border-0 card-header bg-light-indigo fw-bold text-indigo">Informations du compte</div>
                <div class="card-body">
                    <form method="post" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nom complet</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Adresse Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary fw-semibold">Mettre à jour</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="border-0 shadow-sm card">
                <div class="border-0 card-header bg-light-amber fw-bold text-warning">Sécurité & Mot de passe</div>
                <div class="card-body">
                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Mot de passe actuel</label>
                            <input type="password" name="current_password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nouveau mot de passe</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Confirmer le mot de passe</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-warning fw-bold">Changer le mot de passe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
