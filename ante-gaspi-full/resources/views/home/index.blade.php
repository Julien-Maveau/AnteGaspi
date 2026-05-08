@extends('layouts.app')
@section('title', 'Accueil')

@section('content')
{{-- ═══ HERO ══════════════════════════════════════════════════════ --}}
<section class="ag-hero">
    <div class="container position-relative">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6 py-5">
                <p class="text-uppercase mb-2" style="color:var(--ag-primary);font-size:.85rem;letter-spacing:2px;font-family:var(--font-title);">
                    Solution B2B
                </p>
                <h1 class="ag-hero-title mb-3">
                    Anticiper aujourd'hui<br>
                    pour ne plus <span>gaspiller</span><br>
                    demain
                </h1>
                <p class="ag-hero-subtitle mb-4">
                    Ante Gaspi optimise vos commandes grâce à l'intelligence artificielle,
                    réduit le gaspillage alimentaire et améliore votre rentabilité.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('login') }}" class="btn btn-ag-primary btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Accéder à la plateforme
                    </a>
                    <a href="{{ route('support') }}" class="btn btn-ag-outline btn-lg" style="color:#fff;border-color:rgba(255,255,255,0.4);">
                        <i class="bi bi-chat-dots me-2"></i>Nous contacter
                    </a>
                </div>
            </div>

            <div class="col-lg-6 py-5 d-none d-lg-block">
                {{-- Illustration SVG --}}
                <div class="text-center">
                    <svg viewBox="0 0 400 300" xmlns="http://www.w3.org/2000/svg" style="max-width:420px;opacity:.9">
                        <!-- Fond carte -->
                        <rect x="20" y="20" width="360" height="260" rx="16" fill="rgba(255,255,255,0.05)" stroke="rgba(0,203,204,0.3)" stroke-width="1"/>
                        <!-- Graphique simulé -->
                        <polyline points="50,200 100,170 150,185 200,130 250,110 300,125 350,80"
                            fill="none" stroke="#00cbcc" stroke-width="3" stroke-linecap="round"/>
                        <!-- Zone confidence -->
                        <polygon points="50,220 100,195 150,210 200,155 250,135 300,150 350,105 350,80 300,125 250,110 200,130 150,185 100,170 50,200"
                            fill="rgba(0,203,204,0.1)"/>
                        <!-- Points -->
                        <circle cx="200" cy="130" r="5" fill="#00cbcc"/>
                        <circle cx="350" cy="80"  r="5" fill="#00ffff"/>
                        <!-- Label -->
                        <text x="50" y="260" fill="rgba(255,255,255,0.5)" font-size="11" font-family="Arial">Prédictions IA — 30 prochains jours</text>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══ FONCTIONNALITÉS ══════════════════════════════════════════ --}}
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center mb-5" style="font-family:var(--font-title);">
            Une plateforme pensée pour les gestionnaires
        </h2>
        <div class="row g-4">
            @foreach([
                ['icon'=>'bi-graph-up-arrow', 'title'=>'Prédictions IA', 'desc'=>'Algorithmes Prophet et LSTM pour anticiper la demande avec précision sur 30 jours.'],
                ['icon'=>'bi-box-seam',        'title'=>'Gestion du stock', 'desc'=>'Visualisez vos niveaux de stock en temps réel et recevez des alertes automatiques.'],
                ['icon'=>'bi-calendar3',       'title'=>'Calendrier des commandes', 'desc'=>'Planifiez et suivez toutes vos commandes dans une vue calendrier claire.'],
                ['icon'=>'bi-upload',          'title'=>'Import CSV / Excel', 'desc'=>'Importez vos données produits, ventes et stocks en un clic.'],
            ] as $feat)
            <div class="col-md-6 col-lg-3">
                <div class="ag-card h-100 p-4 text-center">
                    <i class="bi {{ $feat['icon'] }} mb-3 d-block" style="font-size:2.5rem;color:var(--ag-primary)"></i>
                    <h5 style="font-family:var(--font-title)">{{ $feat['title'] }}</h5>
                    <p class="text-muted small mt-2">{{ $feat['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
