@extends('layouts.app')
@section('title', 'Stock — ' . $product->name)
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('stock.index') }}" class="btn btn-sm btn-ag-outline"><i class="bi bi-arrow-left"></i></a>
    <h1 class="h3 mb-0"><span class="ag-product-title">{{ $product->name }}</span></h1>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="ag-card">
            <div class="card-header"><i class="bi bi-pencil me-2"></i>Modifier le stock</div>
            <div class="card-body">
                <form method="POST" action="{{ route('stock.update', $stock) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Quantité actuelle ({{ $product->unit }})</label>
                        <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror"
                               value="{{ old('quantity', $stock->quantity) }}" step="0.001" min="0" required>
                        @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Seuil minimum d'alerte</label>
                        <input type="number" name="min_threshold" class="form-control"
                               value="{{ old('min_threshold', $stock->min_threshold) }}" step="0.001" min="0">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Seuil maximum (capacité)</label>
                        <input type="number" name="max_threshold" class="form-control"
                               value="{{ old('max_threshold', $stock->max_threshold) }}" step="0.001" min="0">
                    </div>
                    <button type="submit" class="btn btn-ag-primary w-100">
                        <i class="bi bi-save me-2"></i>Mettre à jour
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="ag-card">
            <div class="card-header"><i class="bi bi-info-circle me-2"></i>Informations produit</div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><td class="text-muted fw-semibold small" width="40%">SKU</td><td>{{ $product->sku ?? '—' }}</td></tr>
                    <tr><td class="text-muted fw-semibold small">Catégorie</td><td>{{ $product->category ?? '—' }}</td></tr>
                    <tr><td class="text-muted fw-semibold small">Unité</td><td>{{ $product->unit }}</td></tr>
                    <tr><td class="text-muted fw-semibold small">Prix unitaire</td><td>{{ number_format($product->unit_price, 2) }} €</td></tr>
                    <tr><td class="text-muted fw-semibold small">DLC</td><td>{{ $product->shelf_life_days ? $product->shelf_life_days.' jours' : '—' }}</td></tr>
                    <tr><td class="text-muted fw-semibold small">Dernière MAJ</td><td>{{ $stock->last_updated?->format('d/m/Y') ?? '—' }}</td></tr>
                </table>

                <hr>
                <p class="mb-1 fw-semibold small text-muted text-uppercase">Niveau de stock</p>
                @php $pct = $stock->stockPercent(); @endphp
                <div class="ag-progress my-2" style="height:14px">
                    <div class="ag-progress-bar {{ $pct < 20 ? 'low' : ($pct < 50 ? 'mid' : '') }}"
                         style="width:{{ $pct }}%"></div>
                </div>
                <div class="d-flex justify-content-between small text-muted">
                    <span>0</span>
                    <span><strong style="color:var(--ag-primary-dark)">{{ $stock->quantity }}</strong> {{ $product->unit }}</span>
                    <span>{{ $stock->max_threshold ?? '∞' }}</span>
                </div>
            </div>
        </div>

        <div class="ag-card mt-3">
            <div class="card-header"><i class="bi bi-graph-up me-2"></i>Prédiction IA</div>
            <div class="card-body text-center py-4">
                <a href="{{ route('predictions.show', $product) }}" class="btn btn-ag-outline">
                    <i class="bi bi-graph-up-arrow me-2"></i>Voir les prédictions pour ce produit
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
