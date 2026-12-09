<?php
namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends SimpleCrudController
{
    protected string $model = Category::class;
    protected string $route = 'admin.categories';
    protected string $title = 'Categories';
    protected array $fields = [['name', 'Name', 'text']];
    protected function rules(): array { return ['name' => 'required|string|max:100']; }
    protected function prepare(array $d): array { return $d + ['slug' => Str::slug($d['name']).'-'.Str::lower(Str::random(3))]; }
}
