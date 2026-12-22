<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    $hasTables = Schema::hasTable('categories') && Schema::hasTable('products');

    $categories = $hasTables
        ? Category::query()
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->where('is_active', true)
            ->orderByDesc('products_count')
            ->get()
        : collect();

    $products = $hasTables
        ? Product::query()
            ->with('category')
            ->where('is_active', true)
            ->orderByRaw('CASE WHEN image_path IS NOT NULL THEN 0 ELSE 1 END')
            ->orderByRaw('CASE WHEN discount_price IS NOT NULL THEN 0 ELSE 1 END')
            ->limit(24)
            ->get()
        : collect();

    return view('home', [
        'dbCategories' => $categories,
        'dbProducts' => $products,
    ]);
});

Route::get('/products', function () {
    $hasTables = Schema::hasTable('categories') && Schema::hasTable('products');

    $categories = $hasTables
        ? Category::query()
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
        : collect();

    $products = $hasTables
        ? Product::query()->with('category')->where('is_active', true)->orderBy('id')->get()
        : collect();

    return view('products', [
        'dbCategories' => $categories,
        'dbProducts' => $products,
    ]);
});

Route::get('/cart', function () {
    return view('cart');
});

Route::get('/orders', function () {
    return view('orders');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/signup', function () {
    return view('signup');
});

Route::get('/admin', function () {
    return view('admin.dashboard');
});

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});
