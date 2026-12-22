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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_cliente')->nullable();
            $table->string('direccion')->nullable();
            $table->text('referencia')->nullable();
            $table->text('nota')->nullable();
            $table->string('tipo_entrega');
            $table->decimal('total', 10, 2)->unsigned();
            $table->enum('estado', ['vendido', 'cancelado'])->default('vendido');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
