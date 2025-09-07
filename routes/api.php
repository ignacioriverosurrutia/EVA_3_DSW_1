<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\ProyectoControllerApi;

Route::post('/login',    [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/ping', fn () => response()->json(['pong' => true]));
Route::get('/uf', [ProyectoController::class, 'mostrarUF']);


Route::middleware('auth:api')->group(function () {


    Route::get('/perfil',  [AuthController::class, 'perfil']);
    Route::post('/logout', [AuthController::class, 'logout']);


    Route::apiResource('proyectos', ProyectoController::class);


    Route::get   ('/proyectosAPI',          [ProyectoControllerApi::class, 'index']);
    Route::get   ('/proyectosAPI/{id}',     [ProyectoControllerApi::class, 'show']);
    Route::post  ('/proyectosAPI',          [ProyectoControllerApi::class, 'store']);
    Route::put   ('/proyectosAPI/{id}',     [ProyectoControllerApi::class, 'update']);
    Route::delete('/proyectosAPI/{id}',     [ProyectoControllerApi::class, 'destroy']);
});