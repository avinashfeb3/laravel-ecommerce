<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/dashboard', [UserController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    // Handle new category submission
    Route::post('/add-category', [AdminController::class, 'postAddCategory'])->name('admin.postaddcategory');

    // Show add-category page (displays existing categories)
    Route::get('/add-category', [AdminController::class, 'displayCategory'])->name('admin.add-category');

    // Delete add-category
    Route::delete('/delete-category/{id}',[AdminController::class, 'deleteCategory'])->name('admin.delete-category');

    // update category
    Route::get('/edit-category/{id}', [AdminController::class, 'editCategory'])->name('admin.edit-category');
    Route::post('/update-category/{id}', [AdminController::class, 'postUpdateCategory'])->name('admin.postupdatecategory');

    // Product Routes Goes here
    Route::get('/add-product', [AdminController::class, 'addProduct'])->name('admin.addproduct');
    Route::post('/add-product', [AdminController::class, 'postAddProduct'])->name('admin.postaddproduct');
    Route::get('/view-product', [AdminController::class, 'viewProduct'])->name('admin.viewproduct');
});

require __DIR__.'/auth.php';
