<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model {
    protected $fillable = ['product_id','store_id','quantity','min_threshold','max_threshold','last_updated'];
    protected $casts    = ['quantity'=>'decimal:3','min_threshold'=>'decimal:3','last_updated'=>'date'];
    public function product() { return $this->belongsTo(Product::class); }
    public function store()   { return $this->belongsTo(Store::class); }
    public function stockPercent(): int {
        if (!$this->max_threshold || $this->max_threshold == 0) return 50;
        return (int) min(100, ($this->quantity / $this->max_threshold) * 100);
    }
}
