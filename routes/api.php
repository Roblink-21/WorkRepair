<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Resources\UserResource;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
// Public routes

// ruta de inicio de sesion
Route::post('/login', [AuthController::class, 'login'])->name('login');
// ruta de registro de usuario
Route::post('/register', [AuthController::class, 'register']);
// Perfil de usuario || Publico
Route::get('/profile/{id}', [ProfileController::class, 'show']);

// Protected routes
Route::middleware(['auth:sanctum', 'auth.api'])->group(function () {
    
     // Cierre de sesion
    Route::post('/logout', [AuthController::class, 'logout']);
    
    //Perfil de usuario
    
    // Perfil de usuario || mostrar estado de ordenes del usuario
    Route::get('notice', [ProfileController::class, 'notice']);

    //Perfil de usuario || mostrar informacion del usuario
    Route::get('showInfo', [ProfileController::class, 'showInfo']);

    //Perfil de usuario || mostrar Avatar del usuario
    //Route::get('showAvatar', [ProfileController::class, 'showAvatar']);

    // Actualizar nombre de usuario de contacto del usuario
    //Route::put('updateUsername', [ProfileController::class, 'updateUsername']);

    // Actualizar datos del usuario
    Route::put('update', [ProfileController::class, 'update']);

    // Actualizar contraseña del usuario
    Route::put('updatePassword', [ProfileController::class, 'changePassword']);

    // Actualizar imagen de perfil del usuario
    Route::post('updateAvatar', [ProfileController::class, 'updateAvatar']);

});