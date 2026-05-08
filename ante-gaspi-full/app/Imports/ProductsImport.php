<?php
namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnError;

class ProductsImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnError
{
    use SkipsErrors;

    public function __construct(private int $storeId) {}

    public function model(array $row): ?Product
    {
        return Product::updateOrCreate(
            ['sku' => $row['sku'], 'store_id' => $this->storeId],
            [
                'name'            => $row['nom'],
                'category'        => $row['categorie'] ?? null,
                'unit'            => $row['unite'] ?? 'kg',
                'unit_price'      => (float)($row['prix_unitaire'] ?? 0),
                'shelf_life_days' => isset($row['dlc_jours']) ? (int)$row['dlc_jours'] : null,
                'store_id'        => $this->storeId,
                'is_active'       => true,
            ]
        );
    }

    public function rules(): array {
        return ['nom' => 'required|string', 'sku' => 'required|string'];
    }
}
