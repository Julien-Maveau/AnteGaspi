@extends('layouts.app')
@section('title', __('messages.support'))
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-4"><i class="bi bi-headset me-2" style="color:var(--ag-primary)"></i>{{ __('messages.support') }}</h1>

        @if(session('success'))
            <div class="ag-alert ag-alert-success rounded mb-4">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        <div class="row g-4">
            {{-- Formulaire --}}
            <div class="col-md-7">
                <div class="ag-card">
                    <div class="card-header"><i class="bi bi-envelope me-2"></i>Nous écrire</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('support.send') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Nom complet</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', auth()->user()?->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Adresse e-mail</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', auth()->user()?->email) }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Sujet</label>
                                <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror"
                                       value="{{ old('subject') }}" required>
                                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold small">Message</label>
                                <textarea name="message" class="form-control @error('message') is-invalid @enderror"
                                          rows="5" required>{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-ag-primary w-100">
                                <i class="bi bi-send me-2"></i>Envoyer le message
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Infos contact & réseaux --}}
            <div class="col-md-5">
                <div class="ag-card mb-3">
                    <div class="card-header"><i class="bi bi-info-circle me-2"></i>Informations</div>
                    <div class="card-body">
                        <p class="mb-2"><i class="bi bi-envelope me-2" style="color:var(--ag-primary)"></i>contact@antegaspi.fr</p>
                        <p class="mb-2"><i class="bi bi-clock me-2" style="color:var(--ag-primary)"></i>Lun–Ven, 9h–18h</p>
                        <p class="mb-0"><i class="bi bi-geo-alt me-2" style="color:var(--ag-primary)"></i>France</p>
                    </div>
                </div>

                <div class="ag-card">
                    <div class="card-header"><i class="bi bi-share me-2"></i>Réseaux sociaux</div>
                    <div class="card-body d-flex flex-column gap-2">
                        <a href="#" class="btn btn-ag-outline w-100">
                            <i class="bi bi-linkedin me-2"></i>LinkedIn
                        </a>
                        <a href="#" class="btn btn-ag-outline w-100">
                            <i class="bi bi-twitter-x me-2"></i>Twitter / X
                        </a>
                        <a href="#" class="btn btn-ag-outline w-100">
                            <i class="bi bi-instagram me-2"></i>Instagram
                        </a>
                    </div>
                </div>

                <div class="ag-card mt-3 p-3 text-center">
                    <small class="text-muted">
                        <strong>Ante Gaspi</strong> — v1.0<br>
                        Développé avec ❤️ pour réduire le gaspillage
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
