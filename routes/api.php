<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaProductoController;
use App\Http\Controllers\UsuarioPedidoController;
use App\Http\Controllers\CategoriaController;



Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
    });

// Usuarios


Route::get('usuarios/{usuario}/pedidos',
[UsuarioPedidoController::class, 'index']);

Route::post('usuarios/{usuario}/pedidos',
[UsuarioPedidoController::class, 'store']);

Route::get('usuarios/{usuario}/pedidos {pedido}',
[UsuarioPedidoController::class, 'show']);

Route::put('usuarios/{usuario}/pedidos {pedido}',
[UsuarioPedidoController::class, 'update']);

Route::delete('usuarios/{usuario}/pedidos {pedido}',
[UsuarioPedidoController::class, 'destroy']);

// Categorias


Route::get('categorias/{categoria}/productos',
[CategoriaProductoController::class, 'index']);

Route::put('categorias/{categoria}/productos', 
[CategoriaProductoController::class, 'update']);

Route::post('categorias/{categoria}/productos', 
[CategoriaProductoController::class, 'store']);

Route::delete('categorias/{categoria}/productos', 
[CategoriaProductoController::class, 'destroy']);

Route::get ('categorias/{categoria}/productos', 
[CategoriaProductoController::class, 'show']);


//

//CATEGORIA
Route:: get('categorias', [CategoriaController::class,'index']);
Route:: get('categorias/{categoria}', [CategoriaController::class,'show']);
Route::put('categorias/{categoria}/',
[CategoriaController::class, 'update']);
Route::post('categorias',
[CategoriaController::class,'store']);
Route::delete('categorias/{categoria}',
[CategoriaController::class, 'destroy']);











