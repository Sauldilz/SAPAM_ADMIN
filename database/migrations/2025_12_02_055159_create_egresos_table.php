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
        Schema::create('egresos', function (Blueprint $table) {
            $table->id('id_egreso');
            $table->unsignedBigInteger('id_caja')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('motivo', 255);
            $table->decimal('monto', 10, 2);
            $table->enum('estado', ['VALIDO', 'CANCELADO'])->default('VALIDO');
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
        Schema::dropIfExists('egresos');
    }
};
