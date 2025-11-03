<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PostController;

// Basis Route
Route::get('/hello', function () {
    return 'Hello World';
});

// Route Parameters
Route::get('/user/{id}', function ($id) {
    return "User ID: " . $id;
});

// Optional Parameters
Route::get('/user/{name?}', function ($name = 'Guest') {
    return "Hello, " . $name;
});

// Named Routes
Route::get('/profilee', function () {
    return('This is the profile page.');
})->name('profilee');
// Redirect to Named Route
Route::get('/redirect-to-profilee', function () {
    return redirect()->route('profilee');
});

// Rute Grup
Route::prefix('admin')->group(function () {
    Route::get('/dashboardd', function () {
        return 'Admin Dashboard';
    });
    Route::get('/profilee', function () {
        return 'Admin Profile';
    });
});

// Route Middleware
Route::get('/dash', function () {
    return 'Dashboard Page';
})->middleware('auth');

// Rute Sumber Daya
Route::get('/posts', [PostController::class, 'index'])
    ->name('posts.index');

Route::get('/product',[ProductController::class, 'index'])->name(name: 'product-index');
Route::get('/product/create', [ProductController::class, 'create'])->name('product-create');
Route::post('/product', [ProductController::class, 'store'])->name('product-store');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product-detail');
Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product-edit');
Route::put('/product/{id}', [ProductController::class, 'update'])->name('product-update');
Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product-deleted');

Route::get('/product/export/excel', [ProductController::class, 'exportExcel'])->name('product-export-excel');
Route::get('/product/export/pdf', [ProductController::class, 'exportPDF'])->name('product-export-pdf');
Route::get('/product/export/jpg', [ProductController::class, 'exportJPG'])->name('product-export-jpg');



Route::get('/', function () {
    return view('welcome');
});

// membatasi akses halaman dashboard untuk role tertentu
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'RoleCheck:admin'])->name('dashboard');

// Route::get('/admin/dashboard', function () {
//     return 'Welcome, Admin!';
// })->middleware(['auth', 'role:admin']); //

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/product/create', [ProductController::class, 'create'])->name('product-create');
Route::post('/product', [ProductController::class, 'store'])->name('product-store');

require __DIR__.'/auth.php';
