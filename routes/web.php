<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PinjamController;
use Illuminate\Support\Facades\Route;
use App\Models\Product;

Route::get('/', function () {
    $query = Product::query();

    if (request('q')) {
        $query->where('nama_barang', 'like', '%' . request('q') . '%');
    }

    $products = $query->withCount([
        'pinjams as pending_count' => function ($q) {
            $q->where('status', 'Pending');
        },
        'pinjams as approved_count' => function ($q) {
            $q->where('status', 'Disetujui');
        }
    ])->paginate(9);

    return view('welcome', compact('products'));
})->name('welcome');

Route::get('/dashboard', function () {
    $products = Product::latest()->take(5)->get();
    $pinjams = \App\Models\Pinjam::with('product')->latest()->take(5)->get();
    return view('dashboard', compact('products', 'pinjams'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('olahraga', ProductController::class);

Route::prefix('pinjam')->name('pinjam.')->group(function () {
    Route::get('/', [PinjamController::class, 'index'])->name('index');
    Route::get('/create/{id}', [PinjamController::class, 'create'])->name('create');
    Route::post('/', [PinjamController::class, 'store'])->name('store');

    Route::post('/{id}/approve', [PinjamController::class, 'approve'])->name('approve');
    Route::post('/{id}/decline', [PinjamController::class, 'decline'])->name('decline');
    Route::post('/{id}/complete', [PinjamController::class, 'complete'])->name('complete');
});

require __DIR__.'/auth.php';