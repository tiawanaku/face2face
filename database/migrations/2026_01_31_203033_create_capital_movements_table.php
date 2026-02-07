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
        Schema::create('capital_movements', function (Blueprint $table) {
            $table->id();

            // ingreso = inyección de capital / cobros
            // egreso  = préstamos / retiros
            $table->enum('tipo', ['ingreso', 'egreso']);

            $table->decimal('monto', 10, 2);

            $table->string('descripcion')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capital_movements');
    }
};
