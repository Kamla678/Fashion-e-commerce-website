<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    public function about()   { return view('pages.about'); }
    public function contact() { return view('pages.contact'); }

    public function send(Request $request)
    {
        $d = $request->validate(['name' => 'required|string|max:100', 'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:150', 'message' => 'required|string|max:3000']);
        DB::table('contact_messages')->insert($d + ['created_at' => now(), 'updated_at' => now()]);
        return back()->with('status', __('Thank you! We will get back to you soon.'));
    }
}
