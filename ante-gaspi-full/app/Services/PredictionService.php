<?php
namespace App\Services;

use App\Models\Product;
use App\Models\Prediction;
use App\Models\Sale;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PredictionService
{
    private string $aiUrl;
    private string $aiToken;

    public function __construct()
    {
        $this->aiUrl   = env('AI_SERVICE_URL', 'http://localhost:8001');
        $this->aiToken = env('AI_SERVICE_TOKEN', '');
    }

    /** Prédictions sur N jours (avec cache 6h en base) */
    public function getPredictions(Product $product, int $days = 30): array
    {
        $cached = Prediction::where('product_id', $product->id)
            ->where('store_id', $product->store_id)
            ->where('prediction_date', '>=', Carbon::today())
            ->where('prediction_date', '<=', Carbon::today()->addDays($days))
            ->where('generated_at', '>=', now()->subHours(6))
            ->orderBy('prediction_date')
            ->get();

        if ($cached->count() >= $days) {
            return $cached->map(fn($p) => [
                'ds' => $p->prediction_date->toDateString(),
                'yhat' => (float) $p->predicted_quantity,
                'yhat_lower' => (float) $p->confidence_lower,
                'yhat_upper' => (float) $p->confidence_upper,
                'model' => $p->model_used,
            ])->toArray();
        }

        return $this->fetchFromAI($product, $days);
    }

    private function fetchFromAI(Product $product, int $days): array
    {
        $history = Sale::where('product_id', $product->id)
            ->where('store_id', $product->store_id)
            ->orderBy('sale_date')
            ->get()
            ->map(fn($s) => ['ds' => $s->sale_date->toDateString(), 'y' => (float)$s->quantity_sold])
            ->toArray();

        if (count($history) < 7) {
            return $this->fallback($product, $days);
        }

        try {
            $response = Http::withToken($this->aiToken)->timeout(30)->post("{$this->aiUrl}/predict", [
                'product_id' => $product->id,
                'store_id'   => $product->store_id,
                'horizon'    => $days,
                'model'      => 'prophet',
                'history'    => $history,
            ]);

            if ($response->successful()) {
                $predictions = $response->json('predictions');
                $this->cachePredictions($product, $predictions);
                return $predictions;
            }
        } catch (\Exception $e) {
            Log::warning("AI service unavailable: " . $e->getMessage());
        }

        return $this->fallback($product, $days);
    }

    /** Prédiction de secours : moyenne mobile */
    private function fallback(Product $product, int $days): array
    {
        $avg = Sale::where('product_id', $product->id)
            ->where('store_id', $product->store_id)
            ->where('sale_date', '>=', now()->subDays(30))
            ->avg('quantity_sold') ?? 10;

        return collect(range(1, $days))->map(function ($i) use ($avg) {
            $factor = 1 + sin($i / 7 * M_PI) * 0.2;
            return [
                'ds'         => Carbon::today()->addDays($i)->toDateString(),
                'yhat'       => round($avg * $factor, 2),
                'yhat_lower' => round($avg * $factor * 0.8, 2),
                'yhat_upper' => round($avg * $factor * 1.2, 2),
                'model'      => 'fallback',
            ];
        })->toArray();
    }

    private function cachePredictions(Product $product, array $predictions): void
    {
        foreach ($predictions as $p) {
            Prediction::updateOrCreate(
                ['product_id' => $product->id, 'store_id' => $product->store_id, 'prediction_date' => $p['ds']],
                ['predicted_quantity' => $p['yhat'], 'confidence_lower' => $p['yhat_lower'] ?? null,
                 'confidence_upper' => $p['yhat_upper'] ?? null, 'model_used' => $p['model'] ?? 'prophet', 'generated_at' => now()]
            );
        }
    }

    public function recommendedQuantity(Product $product, int $days = 7): float
    {
        $total = array_sum(array_column($this->getPredictions($product, $days), 'yhat'));
        $stock = (float) ($product->stock?->quantity ?? 0);
        return round(max(0, $total - $stock), 2);
    }
}
