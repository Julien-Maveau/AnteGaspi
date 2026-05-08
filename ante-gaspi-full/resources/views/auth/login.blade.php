@extends('layouts.app')
@section('title', 'Connexion')

@section('content')
<div class="ag-login-wrapper" style="margin-left:0!important;">
    <div class="ag-login-card">
        <div class="ag-login-logo"><i class="bi bi-leaf-fill"></i> Ante Gaspi</div>
        <p class="text-center text-muted small mb-4">Connectez-vous à votre espace gestionnaire</p>

        @if($errors->any())
            <div class="ag-alert ag-alert-danger mb-3 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold">Adresse e-mail</label>
                <input type="email" name="email" class="ag-form-control"
                       value="{{ old('email') }}" required autofocus
                       placeholder="vous@magasin.fr">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Mot de passe</label>
                <input type="password" name="password" class="ag-form-control"
                       required placeholder="••••••••">
            </div>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Se souvenir de moi</label>
                </div>
            </div>
            <button type="submit" class="btn btn-ag-primary w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
            </button>
        </form>

        <hr class="my-4">
        <p class="text-center small text-muted">
            <a href="{{ route('support') }}" style="color:var(--ag-primary)">
                Problème de connexion ? Contactez le support
            </a>
        </p>
    </div>
</div>
@endsection
