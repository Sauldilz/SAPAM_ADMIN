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
        Schema::create('adeudos', function (Blueprint $table) {
            $table->id('id_adeudo');
            $table->date('mes_anio');
            $table->decimal('monto', 12,2);
            $table->decimal('saldo', 10, 2);      
            $table->enum('estado', ['PENDIENTE','PARCIAL', 'PAGADO'])->default('PENDIENTE');
            $table->unsignedBigInteger('id_contrato');
            $table->foreign('id_contrato')->references('id_contrato')->on('contratos')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['id_contrato', 'mes_anio']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adeudos');
    }
};
