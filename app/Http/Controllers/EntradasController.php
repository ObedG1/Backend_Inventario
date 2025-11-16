<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entrada;

class EntradaController extends Controller
{
    public function index()
    {
        return response()->json(
            Entrada::with('producto')->orderBy('fecha_entrada', 'desc')->get()
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|integer',
            'codigo_producto' => 'required|string',
            'nombre_producto' => 'required|string',
            'cantidad' => 'required|integer|min:1',
        ]);

        $entrada = Entrada::create([
            'producto_id' => $producto->id,
            'codigo_producto' => $producto->codigo,
            'nombre_producto' => $producto->nombre,
            'cantidad' => $request->cantidad,
        ]);

        return response()->json([
            'message' => 'Entrada guardada',
            'entrada' => $entrada
        ]);
    }
}