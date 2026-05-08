{{-- resources/views/admin/users/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Gestion des utilisateurs')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3"><i class="bi bi-people me-2" style="color:var(--ag-primary)"></i>Utilisateurs</h1>
    <a href="{{ route('admin.users.create') }}" class="btn btn-ag-primary">
        <i class="bi bi-person-plus me-1"></i>Nouvel utilisateur
    </a>
</div>
<div class="ag-card">
    <div class="card-body p-0">
        <table class="table ag-table mb-0">
            <thead>
                <tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Magasin</th><th>Statut</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td><strong>{{ $user->name }}</strong></td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @foreach($user->roles as $role)
                        <span class="badge" style="background:var(--ag-primary);color:var(--ag-dark)">{{ $role->name }}</span>
                        @endforeach
                    </td>
                    <td>{{ $user->store?->name ?? '—' }}</td>
                    <td>
                        <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">
                            {{ $user->is_active ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-ag-outline">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-secondary" title="{{ $user->is_active ? 'Désactiver' : 'Activer' }}">
                                <i class="bi bi-{{ $user->is_active ? 'pause' : 'play' }}-circle"></i>
                            </button>
                        </form>
                        @if(!$user->isSuperAdmin())
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Supprimer ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Aucun utilisateur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $users->links() }}</div>
</div>
@endsection
