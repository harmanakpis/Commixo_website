<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProviderController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Provider\ProviderGalleryController;
use App\Http\Controllers\Provider\ProviderProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
     if (auth()->check()) {

        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('provider.dashboard');
    }

    return view('home');
});

/*
|--------------------------------------------------------------------------
| Authenticated & Verified Users
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Provider Dashboard
    Route::get('/provider/dashboard', function () {
        return view('provider.dashboard');
    })->name('provider.dashboard');

    Route::get('/provider/profile', [ProviderProfileController::class, 'edit'])
    ->name('provider.profile.edit');

    Route::patch('/provider/profile', [ProviderProfileController::class, 'update'])
            ->name('provider.profile.update');

        Route::get('/provider/gallery', [ProviderGalleryController::class, 'index'])
            ->name('provider.gallery.index');

        Route::post('/provider/gallery', [ProviderGalleryController::class, 'store'])
            ->name('provider.gallery.store');

        Route::delete('/provider/gallery/{id}', [ProviderGalleryController::class, 'destroy'])
            ->name('provider.gallery.destroy');
          
        Route::get('/provider/documents', [ProviderGalleryController::class, 'documents'])
            ->name('provider.documents');   

        Route::post('/provider/documents', [ProviderGalleryController::class, 'documentsstore'])
         ->name('provider.documentsstore');    

    // Profile (default Breeze profile edit)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

       Route::resource('providers', ProviderController::class)
    ->only(['index', 'show', 'edit', 'update','destroy']);

Route::resource('categories', CategoryController::class);



});

require __DIR__.'/auth.php';
