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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();

            // Relación con cliente
            $table->foreignId('client_id')
                ->constrained()
                ->cascadeOnDelete();

            // Datos del préstamo
            $table->decimal('monto', 10, 2);        // 1000 Bs
            $table->decimal('interes', 5, 2);       // 5 %
            $table->decimal('total_pagar', 10, 2);  // 1050 Bs

            // Estado del préstamo
            $table->enum('estado', [
                'activo',
                'finalizado',
                'en_mora'
            ])->default('activo');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
