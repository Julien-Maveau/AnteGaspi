@extends('layouts.app')
@section('title', __('messages.dashboard'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Bonjour, {{ auth()->user()->name }} 👋</h1>
        <p class="text-muted small">{{ auth()->user()->store?->name }} — {{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</p>
    </div>
</div>

{{-- ═══ KPI ══════════════════════════════════════════════════════ --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="ag-kpi">
            <div class="kpi-value">{{ $stats['total_products'] }}</div>
            <div class="kpi-label">Produits actifs</div>
            <i class="bi bi-box-seam float-end text-muted" style="font-size:1.8rem;opacity:.3;margin-top:-2.5rem"></i>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ag-kpi kpi-warning">
            <div class="kpi-value" style="color:var(--ag-warning)">{{ $stats['low_stock_count'] }}</div>
            <div class="kpi-label">Stocks faibles</div>
            <i class="bi bi-exclamation-triangle float-end text-muted" style="font-size:1.8rem;opacity:.3;margin-top:-2.5rem"></i>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ag-kpi">
            <div class="kpi-value">{{ $stats['pending_orders'] }}</div>
            <div class="kpi-label">Commandes en attente</div>
            <i class="bi bi-clock float-end text-muted" style="font-size:1.8rem;opacity:.3;margin-top:-2.5rem"></i>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="ag-kpi kpi-success">
            <div class="kpi-value" style="color:var(--ag-success)">{{ $stats['delivered_orders'] }}</div>
            <div class="kpi-label">Commandes livrées</div>
            <i class="bi bi-check2-circle float-end text-muted" style="font-size:1.8rem;opacity:.3;margin-top:-2.5rem"></i>
        </div>
    </div>
</div>

{{-- ═══ ACCÈS RAPIDES ════════════════════════════════════════════ --}}
<div class="row g-3 mb-4">
    @foreach([
        ['route'=>'predictions.index','icon'=>'bi-graph-up-arrow','label'=>'Prédictions & Commandes','desc'=>'Consultez les prévisions IA et passez vos commandes'],
        ['route'=>'stock.index',      'icon'=>'bi-box-seam',      'label'=>'Gestion du stock',      'desc'=>'Visualisez et mettez à jour vos niveaux de stock'],
        ['route'=>'calendar.index',   'icon'=>'bi-calendar3',     'label'=>'Calendrier',            'desc'=>'Planifiez vos livraisons'],
    ] as $m)
    <div class="col-md-4">
        <a href="{{ route($m['route']) }}" class="text-decoration-none">
            <div class="ag-card p-4 h-100 text-center">
                <i class="bi {{ $m['icon'] }} mb-3 d-block" style="font-size:2.2rem;color:var(--ag-primary)"></i>
                <h5 style="font-family:var(--font-title)">{{ $m['label'] }}</h5>
                <p class="text-muted small">{{ $m['desc'] }}</p>
            </div>
        </a>
    </div>
    @endforeach
</div>

{{-- ═══ STOCKS CRITIQUES & DERNIÈRES COMMANDES ═══════════════════ --}}
<div class="row g-4">
    <div class="col-lg-6">
        <div class="ag-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-triangle me-2"></i>Stocks critiques</span>
                <a href="{{ route('stock.index') }}" class="btn btn-sm" style="background:rgba(255,255,255,.2);color:inherit;font-size:.78rem">Tout voir</a>
            </div>
            <div class="card-body p-0">
                @forelse($criticalStock as $stock)
                <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
                    <div>
                        <span class="ag-product-title fw-semibold">{{ $stock->product->name }}</span>
                        <small class="d-block text-muted">{{ $stock->product->category }}</small>
                    </div>
                    <div class="text-end">
                        <span class="badge badge-stock-{{ $stock->quantity <= 0 ? 'danger' : 'warning' }}">
                            {{ $stock->quantity }} {{ $stock->product->unit }}
                        </span>
                        <small class="d-block text-muted">min: {{ $stock->min_threshold }}</small>
                    </div>
                </div>
                @empty
                <p class="text-muted text-center py-4"><i class="bi bi-check-circle text-success me-2"></i>Tous les stocks sont OK !</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="ag-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bag-check me-2"></i>Dernières commandes</span>
                <a href="{{ route('predictions.history') }}" class="btn btn-sm" style="background:rgba(255,255,255,.2);color:inherit;font-size:.78rem">Tout voir</a>
            </div>
            <div class="card-body p-0">
                @forelse($recentOrders as $order)
                <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom">
                    <div>
                        <span class="fw-semibold">#{{ $order->id }}</span>
                        <small class="d-block text-muted">{{ $order->order_date->format('d/m/Y') }}</small>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-{{ $order->statusBadgeColor() }}">{{ $order->statusLabel() }}</span>
                        <small class="d-block text-muted">{{ number_format($order->totalAmount(), 2) }} €</small>
                    </div>
                </div>
                @empty
                <p class="text-muted text-center py-4">Aucune commande pour l'instant.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
