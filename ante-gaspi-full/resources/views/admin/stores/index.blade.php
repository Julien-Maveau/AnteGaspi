{{-- resources/views/admin/stores/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Gestion des magasins')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3"><i class="bi bi-shop me-2" style="color:var(--ag-primary)"></i>Magasins</h1>
    <a href="{{ route('admin.stores.create') }}" class="btn btn-ag-primary">
        <i class="bi bi-plus-circle me-1"></i>Nouveau magasin
    </a>
</div>
<div class="ag-card">
    <div class="card-body p-0">
        <table class="table ag-table mb-0">
            <thead><tr><th>Nom</th><th>Ville</th><th>Utilisateurs</th><th>Produits</th><th>Commandes</th><th>Statut</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($stores as $store)
                <tr>
                    <td><strong>{{ $store->name }}</strong></td>
                    <td>{{ $store->city ?? '—' }}</td>
                    <td>{{ $store->users_count }}</td>
                    <td>{{ $store->products_count }}</td>
                    <td>{{ $store->orders_count }}</td>
                    <td><span class="badge bg-{{ $store->is_active ? 'success' : 'secondary' }}">{{ $store->is_active ? 'Actif' : 'Inactif' }}</span></td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('admin.stores.edit', $store) }}" class="btn btn-sm btn-ag-outline"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.stores.destroy', $store) }}" onsubmit="return confirm('Supprimer ce magasin ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Aucun magasin.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $stores->links() }}</div>
</div>
@endsection
