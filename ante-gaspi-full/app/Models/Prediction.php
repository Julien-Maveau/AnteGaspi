<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Prediction extends Model {
    protected $fillable = ['product_id','store_id','prediction_date','predicted_quantity','confidence_lower','confidence_upper','model_used','generated_at'];
    protected $casts    = ['prediction_date'=>'date','generated_at'=>'datetime',
                           'predicted_quantity'=>'decimal:3','confidence_lower'=>'decimal:3','confidence_upper'=>'decimal:3'];
    public function product() { return $this->belongsTo(Product::class); }
    public function store()   { return $this->belongsTo(Store::class); }
}
