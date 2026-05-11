<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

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
            'pending'   => 'En attente', 'confirmed' => 'Confirmee',
            'delivered' => 'Livree',     'cancelled' => 'Annulee',
            default => $this->status,
        };
    }
}
