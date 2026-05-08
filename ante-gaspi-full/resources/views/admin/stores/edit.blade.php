@extends('layouts.app')
@section('title', isset($store) ? 'Modifier le magasin' : 'Nouveau magasin')
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.stores.index') }}" class="btn btn-sm btn-ag-outline"><i class="bi bi-arrow-left"></i></a>
    <h1 class="h3 mb-0">{{ isset($store) ? 'Modifier — '.$store->name : 'Nouveau magasin' }}</h1>
</div>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="ag-card">
            <div class="card-header"><i class="bi bi-shop me-2"></i>{{ isset($store) ? 'Modifier' : 'Créer' }}</div>
            <div class="card-body">
                <form method="POST" action="{{ isset($store) ? route('admin.stores.update', $store) : route('admin.stores.store') }}">
                    @csrf
                    @if(isset($store)) @method('PUT') @endif
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nom du magasin *</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $store->name ?? '') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Adresse</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address', $store->address ?? '') }}">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-8">
                            <label class="form-label fw-semibold small">Ville</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $store->city ?? '') }}">
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold small">Code postal</label>
                            <input type="text" name="postal_code" class="form-control" value="{{ old('postal_code', $store->postal_code ?? '') }}">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Téléphone</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $store->phone ?? '') }}">
                    </div>
                    @if(isset($store))
                    <div class="mb-4 form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" id="isActive" value="1" {{ ($store->is_active ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="isActive">Magasin actif</label>
                    </div>
                    @endif
                    <button type="submit" class="btn btn-ag-primary w-100">
                        <i class="bi bi-save me-2"></i>{{ isset($store) ? 'Enregistrer' : 'Créer le magasin' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
