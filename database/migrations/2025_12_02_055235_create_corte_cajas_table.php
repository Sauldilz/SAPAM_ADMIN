<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('corte_cajas', function (Blueprint $table) {
            $table->id('id_corte');
            $table->unsignedBigInteger('id_caja')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
                     
            $table->enum('estado', ['ABIERTO','CERRADO','CANCELADO'])->default('ABIERTO');

            $table->dateTime('fecha_apertura');
            $table->dateTime('fecha_cierre')->nullable();

            $table->decimal('saldo_inicial', 10, 2)->default(0);
            $table->decimal('ingresos_total', 10, 2)->default(0);
            $table->decimal('egresos_total', 10, 2)->default(0);
            $table->decimal('esperado_total', 10, 2)->default(0);
            $table->decimal('contado_total', 10, 2)->default(0);
            $table->decimal('diferencia', 10, 2)->default(0);

            $table->text('observaciones')->nullable();
            $table->timestamps();
            
            $table->foreign('id_caja')->references('id_caja')->on('cajas')->nullOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('corte_cajas');
    }
};
