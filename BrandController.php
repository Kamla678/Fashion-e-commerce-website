<?php
namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use Illuminate\Support\Str;

class BrandController extends SimpleCrudController
{
    protected string $model = Brand::class;
    protected string $route = 'admin.brands';
    protected string $title = 'Brands';
    protected array $fields = [['name', 'Name', 'text']];
    protected function rules(): array { return ['name' => 'required|string|max:100']; }
    protected function prepare(array $d): array { return $d + ['slug' => Str::slug($d['name']).'-'.Str::lower(Str::random(3))]; }
}
