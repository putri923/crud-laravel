<?php

use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

// Route untuk Products 
Route::get('/products', [ProductController::class, 'index'])->name('products.index'); 
// Route untuk Admin 
Route::middleware(['auth'])->prefix('admin')->group(function () { 
Route::resource('products', ProductController::class)->except(['show']); 
});

require __DIR__.'/auth.php';
