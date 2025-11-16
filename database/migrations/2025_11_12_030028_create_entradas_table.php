<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entradas', function (Blueprint $table) {
    $table->id();
    $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
    $table->string('codigo_producto', 50);
    $table->string('nombre_producto', 255);
    $table->integer('cantidad');
    $table->timestamp('fecha_entrada')->useCurrent();
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('entradas');
    }
};