<?php
namespace App\Http\Controllers;

use App\Models\{Brand, Category, Product, ProductVariant};
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:100', 'category' => 'nullable|string', 'brand' => 'nullable|string',
            'size' => 'nullable|string|max:5', 'color' => 'nullable|string|max:30',
            'min' => 'nullable|numeric|min:0', 'max' => 'nullable|numeric|min:0',
            'sort' => 'nullable|in:newest,price_asc,price_desc,popular',
        ]);

        $products = Product::active()->with(['variants', 'images'])
            ->filter($filters)->paginate(9)->withQueryString();

        return view('shop.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
            'sizes' => ProductVariant::distinct()->orderBy('size')->pluck('size'),
            'colors' => ProductVariant::distinct()->orderBy('color')->pluck('color'),
            'f' => $filters,
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load(['variants', 'images', 'category', 'brand']);

        $related = Product::active()->with(['variants', 'images'])
            ->where('category_id', $product->category_id)->whereKeyNot($product->id)->take(4)->get();

        return view('shop.show', [
            'product' => $product, 'related' => $related,
            'sizes' => $product->variants->pluck('size')->unique()->values(),
            'colors' => $product->variants->pluck('color')->unique()->values(),
        ]);
    }
}
