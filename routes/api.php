<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\ProductosController;
use App\Http\Controllers\EntradasController;
use App\Http\Controllers\VentasController;
use App\Http\Controllers\ProveedoresController;

Route::get('/ping', function () {
    return response()->json(['message' => 'API funcionando correctamente']);
});

//Usuarios
Route::apiResource('usuarios', UsuariosController::class);
Route::post('usuarios/login', [UsuariosController::class, 'login']);

//Entradas
Route::get('/productos/{codigo}', [ProductosController::class, 'show']);
Route::post('/productos/registrar-entrada', [ProductosController::class, 'registrarEntrada']);

//Entradas
Route::get('/entradas', [EntradasController::class, 'index']);
Route::post('/entradas', [EntradasController::class, 'store']);

//Modificar
Route::put('/productos/{id}', [ProductosController::class, 'update']);

//Productos
Route::get('/productos/codigo/{codigo}', [ProductosController::class, 'buscarPorCodigo']);
Route::get('/productos', [ProductosController::class, 'index']);

//Ventas
Route::post('/ventas', [VentasController::class, 'registrarVenta']);
Route::get('/ventas', [VentasController::class, 'listarVentas']);
Route::get('/ventas/{id}', [VentasController::class, 'verVenta']);

//Proveedores
Route::get('/proveedores', [ProveedoresController::class, 'index']);
Route::post('/proveedores', [ProveedoresController::class, 'store']);
Route::delete('/proveedores/{id}', [ProveedoresController::class, 'destroy']);
