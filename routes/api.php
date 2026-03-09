<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Endpoints - Autenticação
Route::prefix('auth')->controller(AuthController::class)->group(function (): void {

    Route::post('/register', 'register');
    Route::post('/login', 'login');

    // Explicar na apresentação por que usa-se o middleware somente no logout
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', 'logout');
    });
});

// Endpoints - Usuário Autenticado
Route::middleware('auth:sanctum')->controller(AuthController::class)->group(function () {
    Route::get('/me', 'me');
});

// Endpoints - Posts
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

// Endpoints - Comentários
Route::controller(CommentController::class)->group(function (): void {

    Route::get('/posts/{post_id}/comments', 'index');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/posts/{post_id}/comments', 'store');
        Route::delete('/comments/{id}', 'destroy');
    });

});
