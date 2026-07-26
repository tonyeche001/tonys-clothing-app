<?php
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;


use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $newArrivals = \App\Models\Product::where('is_new_arrival', true)->latest()->take(10)->get();
    return view('home',compact('newArrivals'));
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/shop', function (\Illuminate\Http\Request $request) {
    $category = $request->query('category');
    $products = $category
    ? \App\Models\Product::where('category', $category)->latest()->get()
    : \App\Models\Product::latest()->get();
    $newArrivals = \App\Models\Product::where('is_new_arrival', true)->latest()->get();
    return view('shop', compact('products','newArrivals','category'));
})->name('shop');
Route::get('/contact', function () {
    return view('contact');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/admin', function () {
    return view('admin.dashboard');
})->middleware(['auth'])->name('admin.dashboard');
Route::get('/admin/products', function () {
    return view('admin.products');
})->name('admin.products');
Route::get('/admin/product/create', function () {
    return view('admin.products.create');
})->name('admin.product.create');
Route::get('/admin/edit', function () {
    return view('admin.edit');
})->name('admin.edit');


Route::resource('products', ProductController::class)
->middleware(['auth']);

use App\Http\Controllers\CartController;
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

use App\Http\Controllers\CheckoutController;
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success/{id}', [CheckoutController::class, 'success'])->name('checkout.success');

Route::get('/admin',[DashboardController::class,'index'])->name('admin.dashboard');


Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store');
Route::middleware(['auth'])->group(function() {
    Route::get('/messages',[ContactMessageController::class, 'index'])->name('messages.index');
    Route::get('/message/{message}',[ContactMessageController::class, 'show'])->name('messages.show');
    Route::delete('/message/{message}',[ContactMessageController::class, 'destroy'])->name('messages.destroy');
    
});

Route::middleware(['auth'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class,'updateStatus'])->name('orders.status');
   
});
Route::middleware(['auth'])->group(function () {
    Route::get('/customers',[CustomerController::class, 'index'])->name('customer.index');
    Route::get('/customers{email}',[CustomerController::class, 'show'])->name('customer.show');
});

require __DIR__.'/auth.php';
