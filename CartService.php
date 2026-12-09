<?php
namespace App\Services;

use App\Models\{Coupon, User};

class CartService
{
    /** @return array{items:\Illuminate\Support\Collection,subtotal:float,discount:float,total:float,coupon:?Coupon} */
    public function summary(User $user, ?string $code = null): array
    {
        $items = $user->cartItems()->with('variant.product.images', 'variant.product.variants')->get();
        $subtotal = (float) $items->sum(fn ($i) => $i->line_total);
        $coupon = $code ? Coupon::where('code', $code)->first() : null;
        if ($coupon && !$coupon->isValidFor($subtotal)) $coupon = null;
        $discount = $coupon ? $coupon->discountFor($subtotal) : 0.0;
        return ['items' => $items, 'subtotal' => $subtotal, 'discount' => $discount, 'total' => $subtotal - $discount, 'coupon' => $coupon];
    }
}
