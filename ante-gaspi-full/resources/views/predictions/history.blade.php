{{-- resources/views/predictions/history.blade.php --}}
@extends('layouts.app')
@section('title', __('messages.order_history'))
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3"><i class="bi bi-clock-history me-2" style="color:var(--ag-primary)"></i>{{ __('messages.order_history') }}</h1>
    <a href="{{ route('predictions.index') }}" class="btn btn-ag-primary">
        <i class="bi bi-plus-circle me-1"></i>Nouvelle commande
    </a>
</div>
<div class="ag-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table ag-table mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Date</th><th>Livraison prévue</th><th>Articles</th><th>Total</th><th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td><strong>#{{ $order->id }}</strong></td>
                        <td>{{ $order->order_date->format('d/m/Y') }}</td>
                        <td>{{ $order->expected_delivery_date?->format('d/m/Y') ?? '—' }}</td>
                        <td>{{ $order->items->count() }} produit(s)</td>
                        <td><strong>{{ number_format($order->totalAmount(), 2) }} €</strong></td>
                        <td><span class="badge bg-{{ $order->statusBadgeColor() }}">{{ $order->statusLabel() }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">{{ __('messages.no_data') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">{{ $orders->links() }}</div>
</div>
@endsection
