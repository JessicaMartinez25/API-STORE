<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pedido;
use Illuminate\Http\Request;

class UsuarioPedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(User $usuario)
    {
        return response () -> json($usuario->pedidos,200);
    }

    public function store(Request $request, User $user)
    {
        $pedido = new Pedido ($request->all());
        $pedido-> user_id = $user->id;
        $pedido->save();


        return response()->json($pedido, 201);
        //
    }

    // Eliminar un pedido de usuario
    public function destroy(user $user, Pedido $pedido)
    {
        if ($pedido->user_id != $user->id){
            return response()->json(['error' => 'El pedido no pertence a este usuario'], 400);
    
        }

        $pedido->delete();
        return response()->json(null, 204);
    
    }
}
