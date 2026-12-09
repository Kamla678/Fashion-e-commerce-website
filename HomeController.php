<?php
namespace App\Http\Controllers;

use App\Models\{Category, Product};
use Illuminate\Http\Request;
use App\Mail\NewsletterWelcome;
use Illuminate\Support\Facades\{DB, Log, Mail};

class HomeController extends Controller
{
    public function index()
    {
        $with = ['variants', 'images'];
        return view('home', [
            'categories' => Category::withCount('products')->take(4)->get(),
            'newArrivals' => Product::active()->with($with)->latest()->take(4)->get(),
            'bestSellers' => Product::active()->with($with)->orderByDesc('sold_count')->take(4)->get(),
            'onSale' => Product::active()->whereNotNull('sale_price')->count(),
        ]);
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|max:255']);
        $new = !DB::table('newsletter_subscribers')->where('email', $data['email'])->exists();
        if ($new) {
            DB::table('newsletter_subscribers')->insert(['email' => $data['email'], 'created_at' => now(), 'updated_at' => now()]);
            try { Mail::to($data['email'])->send(new NewsletterWelcome); }
            catch (\Throwable $e) { Log::warning('Newsletter email failed: '.$e->getMessage()); }
        }
        return back()->with('status', __('Thank you! Check your inbox for your 10% code.'));
    }
}
