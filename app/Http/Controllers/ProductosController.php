<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Entrada;

class ProductosController extends Controller
{
    // Obtener producto por código y (opcional) fecha de caducidad
    public function show(Request $request, $codigo)
    {
        $query = Producto::where('codigo', $codigo);

        if ($request->has('caducidad')) {
            $query->where('caducidad', $request->caducidad);
        }

        $producto = $query->first();

        if (!$producto) {
            return response()->json(['message' => 'Producto no encontrado'], 404);
        }

        return response()->json($producto);
    }

    // Registrar o actualizar producto + crear entrada
    public function registrarEntrada(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string',
            'nombre' => 'required|string',
            'precio' => 'required|numeric',
            'cantidad' => 'required|integer|min:1',
            'caducidad' => 'nullable|date',
            'volumen' => 'nullable|string',
            'proveedor' => 'nullable|string',
        ]);

        // Buscar producto con mismo código Y caducidad
        $producto = Producto::where('codigo', $request->codigo)
                            ->where('caducidad', $request->caducidad)
                            ->first();

        if ($producto) {
            // Ya existe con esa caducidad sumar stock
            $producto->stock += $request->cantidad;
            $producto->precio = $request->precio;
            $producto->volumen = $request->volumen;
            $producto->save();
        } else {
            // Crear nuevo producto con nueva caducidad
            $producto = Producto::create([
                'codigo' => $request->codigo,
                'nombre' => $request->nombre,
                'precio' => $request->precio,
                'stock' => $request->cantidad,
                'caducidad' => $request->caducidad,
                'volumen' => $request->volumen,
                'proveedor' => $request->proveedor,
            ]);
        }

        // Registrar la entrada
        Entrada::create([
            'producto_id' => $producto->id,
            'codigo_producto' => $producto->codigo,
            'nombre_producto' => $producto->nombre,
            'cantidad' => $request->cantidad,
        ]);

        return response()->json([
            'message' => 'Entrada registrada correctamente',
            'producto' => $producto
        ], 200);
    }

    // Actualizar datos de un producto
public function update(Request $request, $id)
{
    $producto = Producto::find($id);

    if (!$producto) {
        return response()->json(['message' => 'Producto no encontrado.'], 404);
    }

    $producto->update($request->all());

    return response()->json([
        'message' => 'Producto actualizado correctamente.',
        'producto' => $producto
    ]);
}

    public function buscarPorCodigo($codigo)
{
    // Buscar todos los productos que tengan el mismo código
    $productos = Producto::where('codigo', $codigo)
        ->orderBy('caducidad', 'asc')
        ->get();

    if ($productos->isEmpty()) {
        return response()->json(['message' => 'No se encontraron productos con ese código'], 404);
    }

    return response()->json($productos);
}

    public function index(){
        $productos = Producto::orderBy('id', 'asc')->get();
        return response()->json($productos);
    }
}