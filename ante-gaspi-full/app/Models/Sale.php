<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model {
    protected $fillable = ['product_id','store_id','sale_date','quantity_sold','revenue'];
    protected $casts    = ['sale_date'=>'date','quantity_sold'=>'decimal:3','revenue'=>'decimal:2'];
    public function product() { return $this->belongsTo(Product::class); }
    public function store()   { return $this->belongsTo(Store::class); }
}
