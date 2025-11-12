<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\AuthController;

Route::get('/status', function () {
    return response()->json(['status' => 'API is running']);
});

Route::get('/usuario', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Rotas de autenticação
Route::prefix('/auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});


// Rotas protegidas
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::prefix('/auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    // Rotas para usuários
    Route::apiResource('/usuarios', UsuarioController::class);

    // Rotas para posts
    Route::apiResource('/posts', PostController::class);

    // Rotas para tags
    Route::apiResource('/tags', TagController::class);

    // Rota adicional para associar tag e post
    Route::post('/posts/{post}/tags', [PostController::class, 'attachTags']);
    Route::delete('/posts/{post}/tags/{tag}', [PostController::class, 'detachTag']);
});