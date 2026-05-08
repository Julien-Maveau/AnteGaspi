@extends('layouts.app')
@section('title', __('messages.predictions'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3"><i class="bi bi-graph-up-arrow me-2" style="color:var(--ag-primary)"></i>{{ __('messages.predictions') }}</h1>
    <a href="{{ route('predictions.history') }}" class="btn btn-ag-outline">
        <i class="bi bi-clock-history me-1"></i>{{ __('messages.order_history') }}
    </a>
</div>

{{-- Tableau des produits avec quantité recommandée --}}
<div class="ag-card">
    <div class="card-header">
        <i class="bi bi-box-seam me-2"></i>Produits — Recommandations de commande (7 prochains jours)
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table ag-table mb-0">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Catégorie</th>
                        <th>Stock actuel</th>
                        <th>{{ __('messages.recommended_order') }}</th>
                        <th>Statut stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>
                            <span class="ag-product-title fw-semibold">{{ $product->name }}</span>
                            <small class="d-block text-muted">{{ $product->sku }}</small>
                        </td>
                        <td><span class="badge bg-light text-dark">{{ $product->category ?? '—' }}</span></td>
                        <td>
                            <strong>{{ $product->stock?->quantity ?? 0 }}</strong>
                            <small class="text-muted">{{ $product->unit }}</small>
                        </td>
                        <td>
                            @if($product->recommended_qty > 0)
                                <span class="fw-bold" style="color:var(--ag-primary-dark)">
                                    {{ $product->recommended_qty }} {{ $product->unit }}
                                </span>
                            @else
                                <span class="text-muted small">Stock suffisant</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-stock-{{ $product->stockStatusColor() }}">
                                {{ $product->stockStatusLabel() }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('predictions.show', $product) }}"
                               class="btn btn-sm btn-ag-outline">
                                <i class="bi bi-bar-chart-line me-1"></i>Détail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">{{ __('messages.no_data') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Formulaire commande globale --}}
<div class="ag-card mt-4">
    <div class="card-header"><i class="bi bi-bag-plus me-2"></i>Passer une commande</div>
    <div class="card-body">
        <form method="POST" action="{{ route('predictions.order') }}" id="orderForm">
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Date de livraison souhaitée</label>
                    <input type="date" name="expected_delivery_date" class="form-control"
                           min="{{ today()->addDay()->toDateString() }}">
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold small">Notes (optionnel)</label>
                    <input type="text" name="notes" class="form-control" placeholder="Instruction particulière...">
                </div>
            </div>

            <div class="table-responsive mb-3">
                <table class="table ag-table">
                    <thead><tr><th>Produit</th><th>Prix unitaire</th><th>Quantité à commander</th></tr></thead>
                    <tbody>
                        @foreach($products as $i => $product)
                        <tr>
                            <td>
                                <input type="hidden" name="items[{{ $i }}][product_id]" value="{{ $product->id }}">
                                <span class="ag-product-title">{{ $product->name }}</span>
                                <small class="text-muted">({{ $product->unit }})</small>
                            </td>
                            <td>{{ number_format($product->unit_price, 2) }} €</td>
                            <td>
                                <input type="number" name="items[{{ $i }}][quantity]"
                                       class="form-control form-control-sm" style="max-width:120px"
                                       step="0.001" min="0"
                                       value="{{ $product->recommended_qty > 0 ? $product->recommended_qty : 0 }}"
                                       placeholder="0">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <button type="submit" class="btn btn-ag-primary">
                <i class="bi bi-send me-2"></i>{{ __('messages.place_order') }}
            </button>
        </form>
    </div>
</div>
@endsection
