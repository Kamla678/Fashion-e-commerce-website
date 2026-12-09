<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    public function profile(Request $request) { return view('account.profile', ['user' => $request->user()]); }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
        ]);
        if (empty($data['password'])) unset($data['password']);
        $user->update($data);
        return back()->with('status', __('Profile updated.'));
    }

    public function orders(Request $request)
    {
        return view('account.orders', ['orders' => $request->user()->orders()->withCount('items')->paginate(10)]);
    }

    public function order(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        return view('account.order', ['order' => $order->load('items', 'address')]);
    }
}
