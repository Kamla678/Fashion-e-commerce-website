<?php
namespace App\Http\Controllers;

use App\Models\{CartItem, ProductVariant};
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request, CartService $cart)
    {
        return view('cart.index', $cart->summary($request->user(), session('coupon')));
    }

    public function add(Request $request)
    {
        $d = $request->validate([
            'product_id' => 'required|exists:products,id', 'size' => 'required|string', 'color' => 'required|string',
            'quantity' => 'required|integer|min:1|max:10',
        ]);
        $variant = ProductVariant::where(['product_id' => $d['product_id'], 'size' => $d['size'], 'color' => $d['color']])->first();
        if (!$variant || $variant->stock < 1) return back()->withErrors(['size' => __('This size/color combination is unavailable.')]);

        $item = CartItem::firstOrNew(['user_id' => $request->user()->id, 'variant_id' => $variant->id]);
        $item->quantity = min(($item->quantity ?? 0) + $d['quantity'], $variant->stock);
        $item->save();
        return redirect()->route('cart')->with('status', __('Added to cart.'));
    }

    public function update(Request $request, CartItem $item)
    {
        abort_unless($item->user_id === $request->user()->id, 403);
        $q = $request->validate(['quantity' => 'required|integer|min:1|max:10'])['quantity'];
        $item->update(['quantity' => min($q, $item->variant->stock)]);
        return back();
    }

    public function remove(Request $request, CartItem $item)
    {
        abort_unless($item->user_id === $request->user()->id, 403);
        $item->delete();
        return back();
    }

    public function coupon(Request $request, CartService $cart)
    {
        $code = strtoupper($request->validate(['code' => 'required|string|max:30'])['code']);
        if (!$cart->summary($request->user(), $code)['coupon']) return back()->withErrors(['code' => __('Invalid or expired coupon.')]);
        session(['coupon' => $code]);
        return back()->with('status', __('Coupon applied.'));
    }
}
