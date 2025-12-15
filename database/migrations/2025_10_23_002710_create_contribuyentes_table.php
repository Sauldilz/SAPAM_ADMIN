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
        Schema::create('contribuyentes', function (Blueprint $table) {
            $table->id('id_contribuyente');
            $table->enum('tipo', ['fisica', 'moral']);
            $table->string('nombre', 120);
            $table->string('rfc', 13)->nullable();
            $table->char('curp', 18)->nullable();
            $table->string('direccion', 120);
            $table->string('correo', 120)->nullable();
            $table->string('telefono', 12)->nullable();
            $table->text('observacion')->nullable();
            $table->enum('estado', ['activo', 'baja'])->default('activo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contribuyentes');
    }
};
