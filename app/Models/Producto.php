<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

     protected $table = 'productos';
     protected $primaryKey = 'id'; // ahora usamos un id autoincremental

    protected $fillable = [
        'codigo',
        'nombre',
        'precio',
        'stock',
        'caducidad',
        'volumen',
        'proveedor',
    ];

    public function entradas()
    {
        return $this->hasMany(Entrada::class, 'codigo_producto', 'codigo');
    }
}