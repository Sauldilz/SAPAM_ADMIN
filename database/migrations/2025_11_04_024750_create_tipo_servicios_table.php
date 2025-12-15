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
        Schema::create('tipo_servicios', function (Blueprint $table) {
            $table->id('id_tiposervicio');
            $table->foreignId('id_tipocon')->constrained('tipo_contratos', 'id_tipocon')->onDelete('cascade');
            $table->string('nombre', 120);
            $table->decimal('costo_fijo', 10, 2)->nullable();
            $table->text('descripcion')->nullable();            
            $table->enum('estado', ['activo', 'baja'])->default('activo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipo_servicios');
    }
};
