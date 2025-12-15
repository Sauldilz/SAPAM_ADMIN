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
        Schema::create('servicios', function (Blueprint $table) {
            $table->id('id_servicio');
            $table->foreignId('id_contrato')->constrained('contratos', 'id_contrato')->onDelete('cascade');
            $table->foreignId('id_tiposervicio')->nullable()->constrained('tipo_servicios', 'id_tiposervicio')->onDelete('cascade');
            $table->text('descripcion')->nullable();
            $table->decimal('costo', 10, 2);
            $table->dateTime('fecha_solicitud');
            $table->date('fecha_programada');
            $table->dateTime('fecha_atencion')->nullable();
            $table->enum('estado', ['pendiente', 'realizado']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servicios');
    }
};
