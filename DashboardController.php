<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Order, Product, ProductVariant, User};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $valid = fn () => Order::where('status', '!=', 'cancelled');
        $daily = collect(range(6, 0))->map(function ($d) use ($valid) {
            $day = now()->subDays($d);
            return ['label' => $day->format('D'), 'total' => (float) $valid()->whereDate('created_at', $day)->sum('total')];
        });

        return view('admin.dashboard', [
            'revenue' => (float) $valid()->sum('total'),
            'ordersCount' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'customers' => User::where('role', 'customer')->count(),
            'products' => Product::count(),
            'daily' => $daily, 'max' => max(1, $daily->max('total')),
            'byStatus' => Order::select('status', DB::raw('count(*) as c'))->groupBy('status')->pluck('c', 'status'),
            'top' => Product::orderByDesc('sold_count')->take(5)->get(),
            'lowStock' => ProductVariant::with('product')->where('stock', '<=', 3)->orderBy('stock')->take(8)->get(),
            'recent' => Order::with('user')->latest()->take(6)->get(),
        ]);
    }

    public function messages()
    {
        return view('admin.messages', ['messages' => DB::table('contact_messages')->latest()->paginate(15)]);
    }
}
