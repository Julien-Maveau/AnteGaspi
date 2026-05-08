<?php
namespace App\Imports;

use App\Models\Stock;
use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnError;

class StockImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;
    public function __construct(private int $storeId) {}

    public function model(array $row): ?Stock
    {
        $product = Product::where('sku', $row['sku'])->where('store_id', $this->storeId)->first();
        if (!$product) return null;

        return Stock::updateOrCreate(
            ['product_id' => $product->id, 'store_id' => $this->storeId],
            [
                'quantity'      => (float)$row['quantite'],
                'min_threshold' => (float)($row['seuil_min'] ?? 0),
                'max_threshold' => isset($row['seuil_max']) ? (float)$row['seuil_max'] : null,
                'last_updated'  => today(),
            ]
        );
    }
}
