<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tipo_contratos', function (Blueprint $table) {
            $table->id('id_tipocon');
            $table->string('nombre', 100);
            $table->string('sigla', 10);
            $table->text('descripcion')->nullable();
            $table->decimal('costo_fijo', 10, 2);  
            $table->decimal('tarifa_mensual', 10, 2)->nullable();         
            $table->enum('estado', ['activo', 'baja'])->default('activo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipo_contratos');
    }
};
