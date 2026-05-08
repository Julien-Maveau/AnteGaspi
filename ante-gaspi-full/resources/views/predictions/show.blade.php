@extends('layouts.app')
@section('title', 'Prédiction — ' . $product->name)

@push('styles')
<style>
.chart-legend-dot { width:12px;height:12px;border-radius:50%;display:inline-block;margin-right:6px; }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('predictions.index') }}" class="btn btn-sm btn-ag-outline">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="h3 mb-0">
            <span class="ag-product-title">{{ $product->name }}</span>
        </h1>
        <p class="text-muted small mb-0">{{ $product->category }} — {{ $product->unit }} — {{ $product->sku }}</p>
    </div>
</div>

{{-- KPI produit --}}
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="ag-kpi">
            <div class="kpi-value">{{ $product->stock?->quantity ?? 0 }} <small class="fs-5">{{ $product->unit }}</small></div>
            <div class="kpi-label">{{ __('messages.current_stock') }}</div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="ag-kpi {{ $recommended > 0 ? 'kpi-warning' : 'kpi-success' }}">
            <div class="kpi-value" style="color:var(--ag-primary-dark)">{{ $recommended }} <small class="fs-5">{{ $product->unit }}</small></div>
            <div class="kpi-label">{{ __('messages.recommended_order') }}</div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="ag-kpi">
            <div class="kpi-value" style="font-size:1.2rem">{{ $predictions[0]['model'] ?? 'prophet' }}</div>
            <div class="kpi-label">{{ __('messages.model_used') }}</div>
        </div>
    </div>
</div>

{{-- Graphique prédiction --}}
<div class="ag-chart-container mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 style="font-family:var(--font-title)">{{ __('messages.predicted_demand') }} — 30 jours</h5>
        <div class="d-flex gap-3 small">
            <span><span class="chart-legend-dot" style="background:#00cbcc"></span>Prédiction</span>
            <span><span class="chart-legend-dot" style="background:rgba(0,203,204,0.2)"></span>Intervalle de confiance</span>
            <span><span class="chart-legend-dot" style="background:#666"></span>Ventes réelles</span>
        </div>
    </div>
    <canvas id="predictionChart" height="100"></canvas>
</div>

{{-- Tableau détaillé --}}
<div class="ag-card">
    <div class="card-header">Détail des prédictions journalières</div>
    <div class="card-body p-0">
        <div class="table-responsive" style="max-height:350px;overflow-y:auto">
            <table class="table ag-table mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Prédiction</th>
                        <th>Min (80%)</th>
                        <th>Max (80%)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($predictions as $p)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($p['ds'])->locale('fr')->isoFormat('ddd D MMM') }}</td>
                        <td><strong>{{ $p['yhat'] }} {{ $product->unit }}</strong></td>
                        <td class="text-muted">{{ $p['yhat_lower'] }}</td>
                        <td class="text-muted">{{ $p['yhat_upper'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const predictions  = @json($predictions);
const salesHistory = @json($salesHistory);

const labels   = predictions.map(p => p.ds);
const yhat     = predictions.map(p => p.yhat);
const yLower   = predictions.map(p => p.yhat_lower);
const yUpper   = predictions.map(p => p.yhat_upper);

// Historique (30 derniers jours alignés)
const salesLabels = salesHistory.map(s => s.date);
const salesQty    = salesHistory.map(s => s.qty);

const ctx = document.getElementById('predictionChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels,
        datasets: [
            {
                label: 'Prédiction',
                data: yhat,
                borderColor: '#00cbcc',
                backgroundColor: 'transparent',
                borderWidth: 2.5,
                pointRadius: 3,
                tension: 0.4,
            },
            {
                label: 'IC Supérieur',
                data: yUpper,
                borderColor: 'transparent',
                backgroundColor: 'rgba(0,203,204,0.15)',
                borderWidth: 0,
                pointRadius: 0,
                fill: '+1',
                tension: 0.4,
            },
            {
                label: 'IC Inférieur',
                data: yLower,
                borderColor: 'transparent',
                backgroundColor: 'rgba(0,203,204,0.15)',
                borderWidth: 0,
                pointRadius: 0,
                fill: false,
                tension: 0.4,
            },
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => `${ctx.dataset.label}: ${ctx.parsed.y} {{ $product->unit }}`
                }
            }
        },
        scales: {
            x: { grid: { color: '#f0f0f0' }, ticks: { maxTicksLimit: 10 } },
            y: { grid: { color: '#f0f0f0' }, beginAtZero: true,
                 title: { display: true, text: 'Quantité ({{ $product->unit }})' } }
        }
    }
});
</script>
@endpush
