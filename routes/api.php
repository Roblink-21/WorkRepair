<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\Orders\OrderController;
use App\Http\Controllers\Api\Equipment\EquipmentController;
use App\Http\Controllers\Api\Customer\CustomerController;
use App\Http\Controllers\Api\Admin\AdminController;
use App\Http\Controllers\Api\Estimacion\EstimateController;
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

 // Estimaciones || Actulizar estado de una estimación especifica del usuario logueado
Route::put('estimates/{id}/accept', [EstimateController::class, 'startProyect']);

// Protected routes
Route::middleware(['auth:sanctum', 'auth.api'])->group(function () {
    
     // Cierre de sesion
    Route::post('/logout', [AuthController::class, 'logout']);

    //Admin
    // Admin || Mostrar todos los usuarios con rol tecnico
    Route::get('users/technical', [AdminController::class, 'usersRole']);

    // Admin || Cambiar el rol de un usuario tecnico a empresa
    Route::put('users/{id}/change-role', [AdminController::class, 'activeRole']);

    // Admin || Mostrar todos los usuarios
    Route::get('users', [AdminController::class, 'allUsers']);

    // Admin || Desactivar un usuario
    Route::put('users/{id}/desactivate', [AdminController::class, 'destroy']);
    
    //Perfil de usuario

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

    //Ordenes

    // Ordenes || Mostrar todas las ordenes del usuario logueado
    Route::get('orders', [OrderController::class, 'notice']);

    // Ordenes || Crear una nueva orden
    Route::post('orders/create', [OrderController::class, 'store']);

    // Ordenes || Mostrar una orden especifica del usuario logueado
    Route::get('orders/{id}', [OrderController::class, 'show']);

    // Ordenes || Actualizar una orden especifica del usuario logueado
    Route::put('orders/{id}', [OrderController::class, 'update']);

    // Ordenes || Cancelar una orden especifica del usuario logueado
    Route::put('orders/{id}/cancel', [OrderController::class, 'cancel']);

    //Equipo

    // Equipo || Mostrar todos los equipos del usuario logueado
    Route::get('equipments', [EquipmentController::class, 'index']);

    // Equipo || Crear un nuevo equipo para una orden especifica del usuario logueado
    //Route::post('orders/{id}/equipments', [EquipmentController::class, 'store']);

    // Equipo || Añadir imagenes a un equipo especifico del usuario logueado
    Route::post('equipments/{id}/images', [EquipmentController::class, 'imagesStore']);

    // Equipo || Mostrar un equipo especifico del usuario logueado
    Route::get('equipments/{id}', [EquipmentController::class, 'show']);

    // Equipo || Actualizar datos de un equipo especifico del usuario logueado
    Route::put('equipments/update/{id}', [EquipmentController::class, 'update']);

    // Equipo || eliminar imagenes de un equipo especifico del usuario logueado
    Route::delete('equipments/{id}/images', [EquipmentController::class, 'destroyImage']);

    //Clientes

    // Clientes || Mostrar todos los clientes del usuario logueado
    Route::get('customers', [CustomerController::class, 'index']);

    // Clientes || Crear un nuevo cliente para una orden especifica del usuario logueado
    //Route::post('orders/{id}/customers', [CustomerController::class, 'store']);

    // Clientes || Mostrar un cliente especifico del usuario logueado
    Route::get('customers/{id}', [CustomerController::class, 'show']);

    // Clientes || Actualizar un cliente especifico del usuario logueado
    Route::put('customers/{id}', [CustomerController::class, 'update']);

    //Estimaciones

    // Estimaciones || Mostrar todas las estimaciones del usuario logueado
    Route::get('estimates', [EstimateController::class, 'index']);

    // Estimaciones || Crear una nueva estimación para una orden especifica del usuario logueado
    //Route::post('orders/{id}/estimates', [EstimateController::class, 'store']);

    // Estimaciones || Mostrar una estimación especifica del usuario logueado
    Route::get('estimates/{id}', [EstimateController::class, 'show']);

    // Estimaciones || Actualizar una estimación especifica del usuario logueado
    Route::put('estimates/{id}', [EstimateController::class, 'update']);

    // Estimaciones || Añadir documentos a una estimación especifica del usuario logueado
    Route::post('estimates/{id}/documents', [EstimateController::class, 'documentStore']);

    // Estimaciones || Eliminar un documento especifico del usuario logueado
    Route::delete('estimates/{id}/documents', [EstimateController::class, 'destroyDocuments']);

    // Estimaciones || Finalizar estado de una estimación especifica del usuario logueado
    Route::put('estimates/{id}/finish', [EstimateController::class, 'finishProyect']);

});