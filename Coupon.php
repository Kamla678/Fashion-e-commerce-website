<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $guarded = [];
    protected $casts = ['expires_at' => 'datetime'];

    public function isValidFor(float $subtotal): bool
    {
        return (!$this->expires_at || $this->expires_at->isFuture())
            && (!$this->usage_limit || $this->used < $this->usage_limit)
            && $subtotal >= $this->min_total;
    }

    public function discountFor(float $subtotal): float
    {
        return round($this->type === 'percent' ? $subtotal * $this->value / 100 : min($this->value, $subtotal), 2);
    }
}
