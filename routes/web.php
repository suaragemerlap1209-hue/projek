<?php

use Illuminate\Support\Facades\Route;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Order;

// ── Pizza Routes ──────────────────────────────────────────────────────────────

// Home
Route::get('/', function () {
    $menuItems = Menu::with('category')->take(4)->get();
    return view('pages.home', compact('menuItems'));
})->name('home');

// Menu dengan filter kategori
Route::get('/menu', function () {
    $categories       = Category::all();
    $selectedCategory = request('category');

    $menuItems = Menu::with('category')
        ->when($selectedCategory, function ($query) use ($selectedCategory) {
            $query->whereHas('category', function ($q) use ($selectedCategory) {
                $q->where('slug', $selectedCategory);
            });
        })
        ->get();

    return view('pages.menu', compact('menuItems', 'categories', 'selectedCategory'));
})->name('menu');

// Detail Menu
Route::get('/menu/{id}', function ($id) {
    $item = Menu::with('category')->findOrFail($id);
    return view('pages.detail', compact('item'));
})->name('menu.detail');

// Orders
Route::get('/orders', function () {
    $orders = Order::with('orderItems.menu.category')->get();
    return view('pages.orders', compact('orders'));
})->name('orders');

Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');

// ── Breeze Routes ─────────────────────────────────────────────────────────────

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile Routes
use App\Http\Controllers\ProfileController;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// Two Factor Authentication
use App\Http\Controllers\TwoFactorController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/settings', function () {
        return view('pages.settings');
    })->name('settings');

    Route::post('/two-factor/enable', [TwoFactorController::class, 'enable'])->name('two-factor.enable');
    Route::post('/two-factor/disable', [TwoFactorController::class, 'disable'])->name('two-factor.disable');
    Route::post('/two-factor/regenerate', [TwoFactorController::class, 'regenerate'])->name('two-factor.regenerate');
});
require __DIR__.'/auth.php';
