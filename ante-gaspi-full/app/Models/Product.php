<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model {
    protected $fillable = ['store_id','name','sku','category','unit','unit_price','shelf_life_days','is_active'];
    protected $casts    = ['is_active'=>'boolean','unit_price'=>'decimal:2'];
    public function store()       { return $this->belongsTo(Store::class); }
    public function stock()       { return $this->hasOne(Stock::class); }
    public function sales()       { return $this->hasMany(Sale::class); }
    public function predictions() { return $this->hasMany(Prediction::class); }
    public function orderItems()  { return $this->hasMany(OrderItem::class); }

    public function stockStatusColor(): string {
        $s = $this->stock;
        if (!$s || $s->quantity <= 0)               return 'danger';
        if ($s->quantity <= $s->min_threshold)       return 'warning';
        return 'success';
    }
    public function stockStatusLabel(): string {
        $s = $this->stock;
        if (!$s || $s->quantity <= 0)               return 'Rupture';
        if ($s->quantity <= $s->min_threshold)       return 'Faible';
        return 'OK';
    }
}
