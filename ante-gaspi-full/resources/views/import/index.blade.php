@extends('layouts.app')
@section('title', 'Import CSV / Excel')
@section('content')
<h1 class="h3 mb-4"><i class="bi bi-upload me-2" style="color:var(--ag-primary)"></i>Import de données</h1>

<div class="row g-4">
    @foreach([
        ['type'=>'products','label'=>'Produits',  'icon'=>'bi-box-seam', 'route'=>'import.products',
         'cols'=>'sku, nom, categorie, unite, prix_unitaire, dlc_jours'],
        ['type'=>'sales',   'label'=>'Ventes',    'icon'=>'bi-graph-up', 'route'=>'import.sales',
         'cols'=>'sku, date (YYYY-MM-DD), quantite_vendue, chiffre_affaires'],
        ['type'=>'stock',   'label'=>'Stocks',    'icon'=>'bi-database', 'route'=>'import.stock',
         'cols'=>'sku, quantite, seuil_min, seuil_max'],
    ] as $imp)
    <div class="col-md-4">
        <div class="ag-card h-100">
            <div class="card-header">
                <i class="bi {{ $imp['icon'] }} me-2"></i>{{ $imp['label'] }}
            </div>
            <div class="card-body d-flex flex-column">
                <p class="text-muted small mb-2">Colonnes attendues :</p>
                <code class="small bg-light p-2 rounded mb-3 d-block">{{ $imp['cols'] }}</code>

                <form method="POST" action="{{ route($imp['route']) }}" enctype="multipart/form-data" class="mt-auto">
                    @csrf
                    <div class="mb-3">
                        <input type="file" name="file" class="form-control form-control-sm"
                               accept=".csv,.xlsx,.xls" required>
                        <small class="text-muted">CSV, XLS ou XLSX — max 5 Mo</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-ag-primary btn-sm flex-grow-1">
                            <i class="bi bi-upload me-1"></i>Importer
                        </button>
                        <a href="{{ route('import.template', $imp['type']) }}"
                           class="btn btn-ag-outline btn-sm" title="Télécharger le modèle CSV">
                            <i class="bi bi-download"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="alert alert-info mt-4" style="border-left:4px solid var(--ag-primary);background:#f0fffe">
    <i class="bi bi-info-circle me-2"></i>
    <strong>Conseil :</strong> Téléchargez le modèle CSV <i class="bi bi-download"></i> pour chaque type
    afin de respecter le format attendu. La colonne <code>sku</code> est la clé de correspondance entre les fichiers.
</div>
@endsection
