<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PageController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->name('api.login');

Route::get('/pages', [PageController::class, 'index'])->name('api.pages.index');
Route::get('/pages/{slug}', [PageController::class, 'show'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('api.pages.show');

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::post('/pages', [PageController::class, 'store'])->name('api.pages.store');
    Route::match(['put', 'patch'], '/pages/{page}', [PageController::class, 'update'])
        ->whereNumber('page')
        ->name('api.pages.update');
    Route::delete('/pages/{page}', [PageController::class, 'destroy'])
        ->whereNumber('page')
        ->name('api.pages.destroy');
});
