<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\DetalleVenta;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class VentasController extends Controller
{
    public function registrarVenta(Request $request)
    {
        \Log::info('Request productos: ', $request->productos);

        $request->validate([
            'productos' => 'required|array|min:1',
            'productos.*.codigo' => 'required|string',
            'productos.*.nombre' => 'required|string',
            'productos.*.precio' => 'required|numeric',
            'productos.*.volumen' => 'nullable|string',
            'productos.*.cantidad' => 'required|integer|min:1'
        ]);

        DB::beginTransaction();
        try {
            $venta = Venta::create([
                'fecha' => now(),
                'total' => 0
            ]);

            $total = 0;

            foreach ($request->productos as $item) {
                // Buscar producto en inventario
                $producto = Producto::where('codigo', $item['codigo'])->first();

                if (!$producto) {
                    DB::rollBack();
                    return response()->json([
                        'message' => "Producto con código {$item['codigo']} no encontrado."
                    ], 404);
                }

                if ($producto->stock < $item['cantidad']) {
                    DB::rollBack();
                    return response()->json([
                        'message' => "Stock insuficiente para el producto {$producto->nombre}."
                    ], 422);
                }

                // Restar stock
                $producto->stock -= $item['cantidad'];
                $producto->save();

                $subtotal = $item['precio'] * $item['cantidad'];
                $total += $subtotal;

                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'codigo_producto' => $item['codigo'],
                    'nombre' => $item['nombre'],
                    'precio' => $item['precio'],
                    'volumen' => $item['volumen'] ?? null,
                    'cantidad' => $item['cantidad'],
                    'subtotal' => $subtotal
                ]);
            }

            $venta->update(['total' => $total]);

            DB::commit();

            return response()->json([
                'message' => 'Venta registrada correctamente',
                'venta_id' => $venta->id
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error($e->getMessage());
            return response()->json(['message' => 'Error al registrar la venta.'], 500);
        }
    }

    public function listarVentas()
    {
        $ventas = Venta::with('detalles')->orderBy('fecha', 'desc')->get();
        return response()->json($ventas);
    }

    public function verVenta($id)
    {
        $venta = Venta::with('detalles')->find($id);

        if (!$venta) {
            return response()->json(['message' => 'Venta no encontrada'], 404);
        }

        return response()->json($venta);
    }
}
