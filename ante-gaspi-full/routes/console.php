<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Commande planifiée : rafraîchissement des prédictions chaque nuit à 2h
Schedule::command('predictions:refresh')->dailyAt('02:00');
