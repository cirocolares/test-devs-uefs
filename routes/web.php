<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\AuthController;

// Rotas públicas
// Route::get('/api/status', function () {
//     return response()->json(['status' => 'API is running']);
// });

Route::get('/login', function () {
    return response()->json(['message' => 'Use a API para autenticação'], 404);
})->name('login');

Route::get('/', function () {
    return view('welcome');
});

// // Rotas de autenticação
// Route::prefix('/api/auth')->group(function () {
//     Route::post('/register', [AuthController::class, 'register']);
//     Route::post('/login', [AuthController::class, 'login']);
// });


// // Rotas protegidas
// Route::middleware('auth:sanctum')->group(function () {
//     // Auth
//     Route::prefix('/api/auth')->group(function () {
//         Route::post('/logout', [AuthController::class, 'logout']);
//         Route::get('/me', [AuthController::class, 'me']);
//     });

//     // Rotas para usuários
//     Route::apiResource('/api/usuarios', UsuarioController::class);

//     // Rotas para posts
//     Route::apiResource('/api/posts', PostController::class);

//     // Rotas para tags
//     Route::apiResource('/api/tags', TagController::class);

//     // Rota adicional para associar tag e post
//     Route::post('/api/posts/{post}/tags', [PostController::class, 'attachTags']);
//     Route::delete('/api/posts/{post}/tags/{tag}', [PostController::class, 'detachTag']);
// });
