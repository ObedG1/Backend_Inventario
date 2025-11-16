<?php

namespace App\Http\Controllers;

use App\Models\Usuarios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuariosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    //Se trae todos los usuarios
    public function index()
    {
        return response()->json(Usuarios::all());
    }

    /**
     * Store a newly created resource in storage.
     */

    //Crea un nuevo usuario en la tabla
    public function store(Request $request)
    {
        $usuarios = Usuarios::create([
            'nombre' => $request->nombre,
            'contra' => bcrypt($request->contra),
            'rol' => $request->rol
        ]);
        return response()->json($usuarios, 201);
    }

    /**
     * Display the specified resource.
     */

    //Mostrar un usuario en especifico
    public function show(string $id)
    {
        $usuarios = Usuarios::find($id);
        if(!$usuarios){
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }
        return response()->json($usuarios);
    }

    /**
     * Update the specified resource in storage.
     */

    //Actualizar un usuario
    public function update(Request $request, $id)
{
    $usuario = Usuarios::find($id);

    if (!$usuario) {
        return response()->json(['message' => 'Usuario no encontrado'], 404);
    }

    // Validación simple
    $request->validate([
        'nombre' => 'required|string|max:255',
        'contra' => 'nullable|string',
        'rol' => 'required|string|max:255',
    ]);

    $usuario->nombre = $request->nombre;
    $usuario->rol = $request->rol;

    // Solo actualiza la contraseña si se envía
    if (!empty($request->contra)) {
        $usuario->contra = bcrypt($request->contra);
    }

    $usuario->save();

    return response()->json($usuario);
}
 
    /**
     * Remove the specified resource from storage.
     */

    //Elimina un usuario
    public function destroy(string $id)
    {
        $usuarios = Usuarios::find($id);
        if (!$usuarios) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $usuarios->delete();
        return response()->json(['message' => 'Usuario eliminado correctamente']);
    }

    //Metodo que verifica el login
    public function login(Request $request)
    {
        $usuario = Usuarios::where('nombre', $request->nombre)->first();

        if (!$usuario || !Hash::check($request->contra, $usuario->contra)) {
            return response()->json(['message' => 'Usuario o contraseña incorrectos'], 401);
        }

        // Devuelve solo la información necesaria
        return response()->json([
            'id' => $usuario->id,
            'nombre' => $usuario->nombre,
            'rol' => $usuario->rol
        ]);
    }
}
