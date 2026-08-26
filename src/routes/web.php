<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\StatusController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StatusController::class, 'index']);

Route::middleware('auth')->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin');

    Route::get('/admin/services/create', [AdminController::class, 'create'])
        ->name('admin.services.create');

    Route::post('/admin/services', [AdminController::class, 'store'])
        ->name('admin.services.store');

    Route::patch('/admin/services/{service}/toggle', [AdminController::class, 'toggle'])
        ->name('admin.services.toggle');
    
        Route::delete('/admin/services/{service}', [AdminController::class, 'destroy'])
    ->name('admin.services.destroy');
});

require __DIR__.'/auth.php';