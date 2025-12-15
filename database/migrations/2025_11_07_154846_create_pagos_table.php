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
        Schema::create('pagos', function (Blueprint $table) {
            $table->id('id_pago');
            $table->foreignId('id_caja')->nullable()->constrained('cajas', 'id_caja')->onDelete('set null');
            $table->foreignId('user_id')->nullable()->constrained('users', 'id')->onDelete('set null');
            $table->foreignId('id_servicio')->nullable()->constrained('servicios', 'id_servicio')->onDelete('cascade');
            $table->string('metodo_pago', 50)->nullable();
            $table->enum('concepto_pago', ['SERVICIO', 'DEUDA', 'CONTRATO']);
            $table->datetime('fecha_pago')->useCurrent();
            $table->decimal('monto_cobrado', 10, 2);
            $table->decimal('monto_recibido', 10, 2);
            $table->decimal('cambio',10,2);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
