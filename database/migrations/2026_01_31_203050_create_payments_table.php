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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Relación con préstamo
            $table->foreignId('loan_id')
                ->constrained()
                ->cascadeOnDelete();

            // Datos del pago diario
            $table->decimal('monto', 10, 2); // 35 Bs
            $table->date('fecha_pago');

            // Estado del pago
            $table->enum('estado', [
                'pendiente',
                'pagado',
                'mora'
            ])->default('pendiente');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
