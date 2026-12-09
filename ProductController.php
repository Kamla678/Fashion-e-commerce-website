<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Brand, Category, OrderItem, Product, ProductImage};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category', 'variants')
            ->when($request->search, fn ($q, $v) => $q->where('name', 'like', "%$v%"))
            ->latest()->paginate(15)->withQueryString();
        return view('admin.products.index', compact('products'));
    }

    public function create() { return view('admin.products.form', $this->formData(new Product)); }

    public function edit(Product $product) { return view('admin.products.form', $this->formData($product->load('variants', 'images'))); }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $product = Product::create($this->fields($data) + ['slug' => $this->uniqueSlug($data['name'])]);
        $this->saveVariants($product, $data['variants']);
        $this->saveImages($product, $request);
        return redirect()->route('admin.products.index')->with('status', 'Product created.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);
        $product->update($this->fields($data));
        $this->saveVariants($product, $data['variants']);
        foreach ($product->images()->whereIn('id', $request->input('remove_images', []))->get() as $img) {
            Storage::disk('public')->delete($img->path);
            $img->delete();
        }
        $this->saveImages($product, $request);
        return redirect()->route('admin.products.index')->with('status', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $sold = OrderItem::whereIn('variant_id', $product->variants()->pluck('id'))->exists();
        if ($sold) {
            $product->update(['is_active' => false]); // keep order history intact
            return back()->with('status', 'Product has past orders, so it was hidden instead of deleted.');
        }
        foreach ($product->images as $img) Storage::disk('public')->delete($img->path);
        $product->delete();
        return back()->with('status', 'Product deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:150', 'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id', 'description' => 'required|string',
            'price' => 'required|numeric|min:0', 'sale_price' => 'nullable|numeric|min:0|lt:price',
            'is_featured' => 'sometimes|boolean', 'is_active' => 'sometimes|boolean',
            'variants' => 'required|array|min:1', 'variants.*.id' => 'nullable|integer',
            'variants.*.size' => 'required|string|max:10', 'variants.*.color' => 'required|string|max:30',
            'variants.*.stock' => 'required|integer|min:0',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
    }

    private function fields(array $d): array
    {
        return ['name' => $d['name'], 'category_id' => $d['category_id'], 'brand_id' => $d['brand_id'] ?? null,
            'description' => $d['description'], 'price' => $d['price'], 'sale_price' => $d['sale_price'] ?? null,
            'is_featured' => !empty($d['is_featured']), 'is_active' => !empty($d['is_active'])];
    }

    private function saveVariants(Product $product, array $rows): void
    {
        $keep = [];
        foreach ($rows as $r) {
            $v = !empty($r['id']) ? $product->variants()->find($r['id']) : null;
            $attrs = ['size' => $r['size'], 'color' => $r['color'], 'stock' => $r['stock']];
            $v ? $v->update($attrs) : $v = $product->variants()->create($attrs + ['sku' => strtoupper(Str::random(4))."-{$product->id}-{$r['size']}-{$r['color']}-".Str::random(3)]);
            $keep[] = $v->id;
        }
        foreach ($product->variants()->whereNotIn('id', $keep)->get() as $old) {
            OrderItem::where('variant_id', $old->id)->exists() ? $old->update(['stock' => 0]) : $old->delete();
        }
    }

    private function saveImages(Product $product, Request $request): void
    {
        $n = $product->images()->max('sort_order') ?? -1;
        foreach ($request->file('images', []) as $file) {
            $product->images()->create(['path' => $file->store('products', 'public'), 'sort_order' => ++$n]);
        }
    }

    private function uniqueSlug(string $name): string
    {
        $slug = Str::slug($name); $i = 2; $base = $slug;
        while (Product::where('slug', $slug)->exists()) $slug = $base.'-'.$i++;
        return $slug;
    }

    private function formData(Product $product): array
    {
        return ['product' => $product, 'categories' => Category::orderBy('name')->get(), 'brands' => Brand::orderBy('name')->get()];
    }
}
