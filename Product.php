<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    protected $guarded = [];
    protected $casts = ['is_featured' => 'boolean', 'is_active' => 'boolean'];

    public function category() { return $this->belongsTo(Category::class); }
    public function brand()    { return $this->belongsTo(Brand::class); }
    public function variants() { return $this->hasMany(ProductVariant::class); }
    public function images()   { return $this->hasMany(ProductImage::class)->orderBy('sort_order'); }

    public function getCurrentPriceAttribute() { return $this->sale_price ?? $this->price; }
    public function getInStockAttribute()      { return $this->variants->sum('stock') > 0; }

    public function getGradientAttribute(): string
    {
        $map = ['Blush' => ['#f7d6dc', '#e8a0b0'], 'Ivory' => ['#fffaf5', '#e8d2c2'], 'Black' => ['#3a2e31', '#1d1a1b'], 'Gold' => ['#e8c88a', '#b8924a']];
        [$a, $b] = $map[$this->variants->first()->color ?? 'Blush'] ?? $map['Blush'];
        return "linear-gradient(160deg,$a,$b)";
    }

    public function scopeActive(Builder $q) { return $q->where('is_active', true); }

    /** Shop filters: search, category, brand, size, color, price range, sort */
    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['search'] ?? null, fn ($q, $v) => $q->where('name', 'like', "%$v%"))
            ->when($f['category'] ?? null, fn ($q, $v) => $q->whereHas('category', fn ($c) => $c->where('slug', $v)))
            ->when($f['brand'] ?? null, fn ($q, $v) => $q->whereHas('brand', fn ($b) => $b->where('slug', $v)))
            ->when($f['size'] ?? null, fn ($q, $v) => $q->whereHas('variants', fn ($x) => $x->where('size', $v)->where('stock', '>', 0)))
            ->when($f['color'] ?? null, fn ($q, $v) => $q->whereHas('variants', fn ($x) => $x->where('color', $v)->where('stock', '>', 0)))
            ->when($f['min'] ?? null, fn ($q, $v) => $q->where('price', '>=', $v))
            ->when($f['max'] ?? null, fn ($q, $v) => $q->where('price', '<=', $v))
            ->when($f['sort'] ?? 'newest', fn ($q, $s) => match ($s) {
                'price_asc'  => $q->orderBy('price'),
                'price_desc' => $q->orderByDesc('price'),
                'popular'    => $q->orderByDesc('sold_count'),
                default      => $q->latest(),
            });
    }
}
