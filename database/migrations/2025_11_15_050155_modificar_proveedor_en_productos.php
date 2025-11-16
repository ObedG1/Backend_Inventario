<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('productos', function (Blueprint $table) {
        // Eliminar el campo viejo
        if (Schema::hasColumn('productos', 'proveedor_id')) {
            $table->dropColumn('proveedor_id');
        }

        // Crear el nuevo campo string
        $table->string('proveedor')->nullable();
    });
}

    public function down(){
        
    Schema::table('productos', function (Blueprint $table) {
        // Volver al estado anterior si hicieras rollback
        $table->integer('proveedor_id')->nullable();
        $table->dropColumn('proveedor');
    });
}
};
