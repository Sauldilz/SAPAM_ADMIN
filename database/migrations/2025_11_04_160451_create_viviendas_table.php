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
        Schema::create('viviendas', function (Blueprint $table) {
            $table->id('id_vivienda');
            $table->foreignId('id_contribuyente')->constrained('contribuyentes', 'id_contribuyente')->onDelete('cascade');
            $table->string('calle', 140);
            $table->string('numero_casa', 40);
            $table->string('barrio', 80);
            $table->string('codigo_postal', 20);
            $table->string('lote', 45)->nullable();
            $table->string('manzana', 45)->nullable();
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('viviendas');
    }
};
