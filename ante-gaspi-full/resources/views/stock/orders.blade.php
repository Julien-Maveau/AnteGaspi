@extends('layouts.app')
@section('title', 'Commandes en cours')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3"><i class="bi bi-bag-check me-2" style="color:var(--ag-primary)"></i>Commandes en cours</h1>
    <a href="{{ route('stock.index') }}" class="btn btn-ag-outline"><i class="bi bi-arrow-left me-1"></i>Retour stock</a>
</div>
<div class="ag-card">
    <div class="card-body p-0">
        <table class="table ag-table mb-0">
            <thead><tr><th>#</th><th>Date commande</th><th>Livraison prévue</th><th>Produits</th><th>Total</th><th>Statut</th></tr></thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td><strong>#{{ $order->id }}</strong></td>
                    <td>{{ $order->order_date->format('d/m/Y') }}</td>
                    <td>{{ $order->expected_delivery_date?->format('d/m/Y') ?? '—' }}</td>
                    <td>
                        @foreach($order->items->take(3) as $item)
                        <span class="badge bg-light text-dark me-1">{{ $item->product->name }}</span>
                        @endforeach
                        @if($order->items->count() > 3)
                        <span class="text-muted small">+{{ $order->items->count() - 3 }}</span>
                        @endif
                    </td>
                    <td>{{ number_format($order->totalAmount(), 2) }} €</td>
                    <td><span class="badge bg-{{ $order->statusBadgeColor() }}">{{ $order->statusLabel() }}</span></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Aucune commande en cours.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $orders->links() }}</div>
</div>
@endsection
