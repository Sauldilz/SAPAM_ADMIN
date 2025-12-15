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
        Schema::create('pago_deudas', function (Blueprint $table) {
            $table->id('id_pagodeuda');
            $table->unsignedBigInteger('id_pago');   // FK a pagos
            $table->unsignedBigInteger('id_adeudo')->nullable(); // FK a adeudos

            $table->decimal('monto_aplicado', 10, 2);
            $table->dateTime('fecha')->useCurrent();

            $table->timestamps();

            $table->foreign('id_pago')
                ->references('id_pago')->on('pagos')
                ->onDelete('cascade');

            $table->foreign('id_adeudo')
                ->references('id_adeudo')->on('adeudos')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pago_deudas');
    }
};
