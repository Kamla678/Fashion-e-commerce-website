<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        return view('account.wishlist', ['products' => $request->user()->wishlist()->with('variants', 'images')->get()]);
    }

    public function toggle(Request $request, Product $product)
    {
        $res = $request->user()->wishlist()->toggle($product->id);
        return back()->with('status', $res['attached'] ? __('Added to wishlist.') : __('Removed from wishlist.'));
    }
}
