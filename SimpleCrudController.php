<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

/** Base for small resources (categories, brands, coupons): one list page with add / inline edit / delete. */
abstract class SimpleCrudController extends Controller
{
    protected string $model;
    protected string $route;   // route name prefix, e.g. admin.categories
    protected string $title;
    protected array $fields;   // [name, label, type, options?]
    abstract protected function rules(): array;
    protected function prepare(array $data): array { return $data; }

    public function index()
    {
        return view('admin.simple.index', ['rows' => $this->model::latest()->get(), 'title' => $this->title,
            'route' => $this->route, 'fields' => $this->fields]);
    }

    public function store(Request $request)
    {
        $this->model::create($this->prepare($request->validate($this->rules())));
        return back()->with('status', 'Saved.');
    }

    public function update(Request $request, int $id)
    {
        $this->model::findOrFail($id)->update($this->prepare($request->validate($this->rules(), [], [])));
        return back()->with('status', 'Updated.');
    }

    public function destroy(int $id)
    {
        try { $this->model::findOrFail($id)->delete(); }
        catch (QueryException) { return back()->withErrors(['delete' => 'Cannot delete: it is still in use.']); }
        return back()->with('status', 'Deleted.');
    }
}
