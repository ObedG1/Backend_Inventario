<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id(); // nueva PK autoincremental
            $table->string('codigo', 50); // ya no es primary
            $table->string('nombre', 255);
            $table->decimal('precio', 10, 2);
            $table->integer('stock')->default(0);
            $table->date('caducidad')->nullable();
            $table->string('volumen', 100)->nullable();
            $table->string('proveedor')->nullable();
            $table->timestamps();

            // índice compuesto opcional para evitar duplicados exactos
            $table->unique(['codigo', 'caducidad']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};