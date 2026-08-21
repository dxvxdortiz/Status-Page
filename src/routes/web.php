<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\StatusController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StatusController::class, 'index']);

Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin');

    Route::patch('/admin/services/{service}/toggle', [AdminController::class, 'toggle'])
        ->name('admin.services.toggle');
});

require __DIR__.'/auth.php';