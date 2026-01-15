<?php

use App\Http\Controllers\CommentsController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\VideoPostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('news')
    ->name('news.')
    ->group(function () {
        Route::get('list', [NewsController::class, 'index'])->name('list');
        Route::post('store', [NewsController::class, 'store'])->name('store');
        Route::get('{news}/show', [NewsController::class, 'show'])->name('show');
    });
Route::prefix('video-posts')
    ->name('video-posts.')
    ->group(function () {
        Route::get('list', [VideoPostController::class, 'index'])->name('list');
        Route::post('store', [VideoPostController::class, 'store'])->name('store');
        Route::get('{video_post}/show', [VideoPostController::class, 'show'])->name('show');
    });
Route::prefix('comments')
    ->name('comments.')
    ->group(function () {
        Route::get('{comment}/show', [CommentsController::class, 'show'])->name('show');
        Route::post('store', [CommentsController::class, 'store'])->name('store');
        Route::put('{comment}/update', [CommentsController::class, 'update'])->name('update');
        Route::delete('{comment}/destroy', [CommentsController::class, 'destroy'])->name('destroy');
    });
