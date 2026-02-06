<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/posts', [PostController::class, 'index'])->name('consultarPosts');

Route::get('/posts/{id}', [PostController::class, 'show'])->name('consultarUnPost');

Route::put('/posts/{id}', [PostController::class, 'edit'])->name('editarUnPost');

Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('eliminarUnPost');

Route::fallback(function(){// Ruta que salta cuando el usuario introduce una ruta inexistente

    return response()->json(['msg' => 'Ruta no encontrada'], 404);
});
