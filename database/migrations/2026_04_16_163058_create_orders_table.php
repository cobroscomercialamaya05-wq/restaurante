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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // PRODUCTO
            $table->string('producto');

            // PRECIO UNITARIO
            $table->decimal('precio', 8, 2);

            // DATOS DEL CLIENTE
            $table->string('nombre');
            $table->string('dui');
            $table->string('telefono');

            // TOTAL DEL PEDIDO
            $table->decimal('total', 8, 2)->nullable();

            // FECHAS
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};