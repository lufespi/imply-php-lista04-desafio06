<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->controller(AuthController::class)->group(function (): void {

    Route::post('/register', 'register');
    Route::post('/login', 'login');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/logout', 'logout');
    });
});

Route::middleware('auth:sanctum')->controller(AuthController::class)->group(function () {
    Route::get('/me', 'me');
});

Route::prefix('posts')->controller(PostController::class)->group(function (): void {

    Route::get('/', 'index');
    Route::get('/{id}', 'show');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/', 'store');
        Route::put('/{id}', 'update');
        Route::delete('/{id}', 'destroy');
        Route::patch('/{id}/archive', 'archive');
    });
});

Route::controller(CommentController::class)->group(function (): void {

    Route::get('/posts/{post_id}/comments', 'index');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/posts/{post_id}/comments', 'store');
        Route::delete('/comments/{id}', 'destroy');
    });

});
