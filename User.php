<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'phone', 'role'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['password' => 'hashed']; }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function addresses()     { return $this->hasMany(Address::class); }
    public function orders()        { return $this->hasMany(Order::class)->latest(); }
    public function cartItems()     { return $this->hasMany(CartItem::class); }
    public function wishlist()      { return $this->belongsToMany(Product::class, 'wishlists')->withTimestamps(); }
}
