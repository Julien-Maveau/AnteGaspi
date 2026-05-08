<?php
namespace App\Imports;

use App\Models\Sale;
use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnError;

class SalesImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;
    public function __construct(private int $storeId) {}

    public function model(array $row): ?Sale
    {
        $product = Product::where('sku', $row['sku'])->where('store_id', $this->storeId)->first();
        if (!$product) return null;

        return Sale::updateOrCreate(
            ['product_id' => $product->id, 'store_id' => $this->storeId, 'sale_date' => $row['date']],
            ['quantity_sold' => (float)$row['quantite_vendue'], 'revenue' => (float)($row['chiffre_affaires'] ?? 0)]
        );
    }
}
