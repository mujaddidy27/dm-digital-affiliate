<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AffiliateProductController;
use App\Http\Controllers\ProductResearchController;
use App\Http\Controllers\ProductScoringController;
use App\Http\Controllers\AIContentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('products', ProductController::class);
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
    ->name('products.destroy');
    Route::get('/affiliate-products',
    [AffiliateProductController::class, 'index']
    )->name('affiliate-products.index');

    Route::get('/product-research',
    [ProductResearchController::class, 'index']
    )->name('product-research.index');
    Route::post('/product-research',
    [ProductResearchController::class, 'research']
    )->name('product-research.run');
    Route::post('/product-research/save',
    [ProductResearchController::class, 'saveProduct']
    )->name('product-research.save');

    Route::post('/products/{product}/score',
    [ProductScoringController::class, 'score']
    )->name('products.score');

    Route::get('/products/{product}/ai-content',
    [AIContentController::class, 'index']
    )->name('ai-content.index');
    Route::post('/products/{product}/ai-content',
    [AIContentController::class, 'generate']
    )->name('ai-content.generate');
    // EDIT KONTEN
Route::get('/products/{product}/ai-content/{content}/edit',
    [AIContentController::class, 'edit']
)->name('ai-content.edit');

// UPDATE KONTEN
Route::put('/products/{product}/ai-content/{content}',
    [AIContentController::class, 'update']
)->name('ai-content.update');

// HAPUS KONTEN
Route::delete('/products/{product}/ai-content/{content}',
    [AIContentController::class, 'destroy']
)->name('ai-content.destroy');
});

require __DIR__.'/auth.php';
