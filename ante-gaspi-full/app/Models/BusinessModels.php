<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model {
    protected $fillable = ['product_id','store_id','sale_date','quantity_sold','revenue'];
    protected $casts    = ['sale_date'=>'date','quantity_sold'=>'decimal:3','revenue'=>'decimal:2'];
    public function product() { return $this->belongsTo(Product::class); }
    public function store()   { return $this->belongsTo(Store::class); }
}

class Prediction extends Model {
    protected $fillable = ['product_id','store_id','prediction_date','predicted_quantity','confidence_lower','confidence_upper','model_used','generated_at'];
    protected $casts    = ['prediction_date'=>'date','generated_at'=>'datetime',
                           'predicted_quantity'=>'decimal:3','confidence_lower'=>'decimal:3','confidence_upper'=>'decimal:3'];
    public function product() { return $this->belongsTo(Product::class); }
    public function store()   { return $this->belongsTo(Store::class); }
}

class Order extends Model {
    protected $fillable = ['store_id','user_id','status','order_date','expected_delivery_date','notes'];
    protected $casts    = ['order_date'=>'date','expected_delivery_date'=>'date'];
    public function store() { return $this->belongsTo(Store::class); }
    public function user()  { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function totalAmount(): float {
        return $this->items->sum(fn($i) => $i->quantity_ordered * $i->unit_price);
    }
    public function statusBadgeColor(): string {
        return match($this->status) {
            'confirmed' => 'success', 'delivered' => 'primary',
            'cancelled' => 'danger',  default => 'warning',
        };
    }
    public function statusLabel(): string {
        return match($this->status) {
            'pending'   => 'En attente', 'confirmed' => 'Confirmée',
            'delivered' => 'Livrée',     'cancelled' => 'Annulée',
            default => $this->status,
        };
    }
}

class OrderItem extends Model {
    protected $fillable = ['order_id','product_id','quantity_ordered','unit_price'];
    protected $casts    = ['quantity_ordered'=>'decimal:3','unit_price'=>'decimal:2'];
    public function order()   { return $this->belongsTo(Order::class); }
    public function product() { return $this->belongsTo(Product::class); }
}

class SupportTicket extends Model {
    protected $fillable = ['name','email','user_id','subject','message','status'];
    public function user() { return $this->belongsTo(User::class); }
}
