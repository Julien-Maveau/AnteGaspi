<?php
// app/Models/User.php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable {
    use Notifiable, HasRoles;
    protected $fillable = ['name','email','password','store_id','preferred_locale','is_active'];
    protected $hidden   = ['password','remember_token'];
    protected $casts    = ['email_verified_at'=>'datetime','password'=>'hashed','is_active'=>'boolean'];
    public function store()   { return $this->belongsTo(Store::class); }
    public function orders()  { return $this->hasMany(Order::class); }
    public function tickets() { return $this->hasMany(SupportTicket::class); }
    public function isSuperAdmin(): bool { return $this->hasRole('super-admin'); }
    public function isAdmin(): bool      { return $this->hasRole('admin'); }
    public function isManager(): bool    { return $this->hasRole('gestionnaire'); }
}
