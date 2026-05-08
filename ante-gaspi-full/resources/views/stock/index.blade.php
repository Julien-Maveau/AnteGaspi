{{-- resources/views/stock/index.blade.php --}}
@extends('layouts.app')
@section('title', __('messages.stock'))
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3"><i class="bi bi-box-seam me-2" style="color:var(--ag-primary)"></i>{{ __('messages.stock') }}</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('stock.orders') }}" class="btn btn-ag-outline">
            <i class="bi bi-bag-check me-1"></i>Commandes en cours
        </a>
        <a href="{{ route('import.index') }}" class="btn btn-ag-outline">
            <i class="bi bi-upload me-1"></i>Importer
        </a>
    </div>
</div>

<div class="ag-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table ag-table mb-0">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Catégorie</th>
                        <th>Stock</th>
                        <th>Niveau</th>
                        <th>DLC (jours)</th>
                        <th>Statut</th>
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
                        <td>{{ $product->category ?? '—' }}</td>
                        <td>
                            <strong>{{ $product->stock?->quantity ?? 0 }}</strong>
                            <small class="text-muted">/ {{ $product->stock?->max_threshold ?? '∞' }} {{ $product->unit }}</small>
                        </td>
                        <td style="min-width:120px">
                            @php $pct = $product->stock?->stockPercent() ?? 0; @endphp
                            <div class="ag-progress">
                                <div class="ag-progress-bar {{ $pct < 20 ? 'low' : ($pct < 50 ? 'mid' : '') }}"
                                     style="width:{{ $pct }}%"></div>
                            </div>
                            <small class="text-muted">{{ $pct }}%</small>
                        </td>
                        <td>{{ $product->shelf_life_days ?? '—' }}</td>
                        <td>
                            <span class="badge badge-stock-{{ $product->stockStatusColor() }}">
                                {{ $product->stockStatusLabel() }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('stock.show', $product) }}" class="btn btn-sm btn-ag-outline">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">{{ __('messages.no_data') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">{{ $products->links() }}</div>
</div>
@endsection
