<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\PredictionService;
use Illuminate\Console\Command;

class RefreshPredictions extends Command
{
    protected $signature   = 'predictions:refresh {--store= : ID du magasin spécifique}';
    protected $description = 'Rafraîchit les prédictions IA pour tous les produits actifs';

    public function handle(PredictionService $service): int
    {
        $query = Product::with('stock')->where('is_active', true);

        if ($storeId = $this->option('store')) {
            $query->where('store_id', $storeId);
        }

        $products = $query->get();
        $bar      = $this->output->createProgressBar($products->count());
        $bar->start();

        foreach ($products as $product) {
            try {
                $service->getPredictions($product, 30);
            } catch (\Exception $e) {
                $this->warn(" Erreur pour {$product->name}: {$e->getMessage()}");
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("✅ Prédictions rafraîchies pour {$products->count()} produits.");

        return Command::SUCCESS;
    }
}
