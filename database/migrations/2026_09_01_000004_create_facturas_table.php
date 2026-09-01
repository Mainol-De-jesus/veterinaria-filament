<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facturas', function (Blueprint $table) {
            $table->id('id_factura');
            $table->string('numero_factura', 50)->unique();
            $table->unsignedBigInteger('id_cliente');
            $table->unsignedBigInteger('id_mascota')->nullable();
            $table->unsignedBigInteger('id_consulta')->nullable();
            $table->date('fecha_emision');
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('impuesto', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->string('estado')->default('pendiente'); // pendiente, pagada, anulada
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_cliente')->references('id_cliente')->on('clientes');
            $table->foreign('id_mascota')->references('id_mascota')->on('mascotas')->nullOnDelete();
            $table->foreign('id_consulta')->references('id_consulta')->on('consultas')->nullOnDelete();
        });

        Schema::create('factura_detalles', function (Blueprint $table) {
            $table->id('id_detalle');
            $table->unsignedBigInteger('id_factura');
            $table->unsignedBigInteger('id_producto')->nullable();
            $table->string('concepto');
            $table->integer('cantidad')->default(1);
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();

            $table->foreign('id_factura')->references('id_factura')->on('facturas')->cascadeOnDelete();
            $table->foreign('id_producto')->references('id_producto')->on('productos')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factura_detalles');
        Schema::dropIfExists('facturas');
    }
};
