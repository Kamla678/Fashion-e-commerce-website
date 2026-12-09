<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Order, ProductVariant};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('user')->withCount('items')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))->latest()->paginate(15)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order) { return view('admin.orders.show', ['order' => $order->load('items', 'address', 'user')]); }

    public function update(Request $request, Order $order)
    {
        $d = $request->validate(['status' => 'required|in:pending,paid,shipped,delivered,cancelled', 'tracking_no' => 'nullable|string|max:60']);
        DB::transaction(function () use ($order, $d) {
            if ($d['status'] === 'cancelled' && $order->status !== 'cancelled') {
                foreach ($order->items as $i) ProductVariant::whereKey($i->variant_id)->increment('stock', $i->quantity); // restock
            }
            abort_if($order->status === 'cancelled' && $d['status'] !== 'cancelled', 422, 'A cancelled order cannot be reopened.');
            $order->update($d);
        });
        return back()->with('status', 'Order updated.');
    }
}
