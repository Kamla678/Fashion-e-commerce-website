<?php
use App\Http\Controllers\Admin as A;
use App\Http\Controllers\{PaymentController, PageController, AccountController, AuthController, CartController, CheckoutController, HomeController, ShopController, WishlistController};
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{product:slug}', [ShopController::class, 'show'])->name('product.show');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'send'])->name('contact.send')->middleware('throttle:5,1');
Route::get('/lang/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['en', 'ar'], true), 404);
    session(['locale' => $locale]);
    return back();
})->name('lang');
Route::post('/paymob/webhook', [PaymentController::class, 'webhook'])->name('paymob.webhook');
Route::get('/paymob/return', [PaymentController::class, 'back'])->name('paymob.return');
Route::post('/newsletter', [HomeController::class, 'subscribe'])->name('newsletter');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{item}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/coupon', [CartController::class, 'coupon'])->name('cart.coupon');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders/{order}/pay', [PaymentController::class, 'start'])->name('payment.start');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    Route::get('/account', [AccountController::class, 'profile'])->name('account');
    Route::put('/account', [AccountController::class, 'update'])->name('account.update');
    Route::get('/account/orders', [AccountController::class, 'orders'])->name('account.orders');
    Route::get('/account/orders/{order}', [AccountController::class, 'order'])->name('account.order');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [A\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/messages', [A\DashboardController::class, 'messages'])->name('messages');
    Route::resource('products', A\ProductController::class)->except('show');
    Route::get('/customers', [A\CustomerController::class, 'index'])->name('customers');
    Route::get('/orders', [A\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [A\OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{order}', [A\OrderController::class, 'update'])->name('orders.update');
    foreach (['categories' => A\CategoryController::class, 'brands' => A\BrandController::class, 'coupons' => A\CouponController::class] as $name => $ctl) {
        Route::resource($name, $ctl)->only(['index', 'store', 'update', 'destroy']);
    }
});
