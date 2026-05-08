@extends('layouts.app')
@section('title', 'Vue globale — Super Admin')
@section('content')
<h1 class="h3 mb-4"><i class="bi bi-building me-2" style="color:var(--ag-primary)"></i>Vue globale — tous les magasins</h1>
<div class="row g-4">
    @foreach($stores as $store)
    <div class="col-md-6 col-xl-4">
        <div class="ag-card h-100">
            <div class="card-header d-flex justify-content-between">
                <span><i class="bi bi-shop me-2"></i>{{ $store->name }}</span>
                <span class="badge bg-{{ $store->is_active ? 'success' : 'secondary' }}">{{ $store->is_active ? 'Actif' : 'Inactif' }}</span>
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">{{ $store->city }} {{ $store->postal_code }}</p>
                <div class="row text-center g-2">
                    <div class="col-4">
                        <div class="fw-bold fs-4" style="color:var(--ag-primary)">{{ $store->users_count }}</div>
                        <small class="text-muted">Utilisateurs</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold fs-4" style="color:var(--ag-primary)">{{ $store->products_count }}</div>
                        <small class="text-muted">Produits</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold fs-4" style="color:var(--ag-primary)">{{ $store->orders_count }}</div>
                        <small class="text-muted">Commandes</small>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white">
                <a href="{{ route('admin.stores.edit', $store) }}" class="btn btn-sm btn-ag-outline w-100">
                    <i class="bi bi-pencil me-1"></i>Gérer ce magasin
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
