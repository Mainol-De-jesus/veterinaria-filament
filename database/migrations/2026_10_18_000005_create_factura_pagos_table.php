<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factura_pagos', function (Blueprint $table) {
            $table->id('id_pago');
            $table->string('numero_pago', 50)->unique();
            $table->unsignedBigInteger('id_factura');
            $table->date('fecha_pago');
            $table->decimal('monto', 12, 2);
            $table->string('metodo_pago', 50); // 'efectivo', 'tarjeta_debito', 'tarjeta_credito', 'transferencia', 'cheque', 'otro'
            $table->string('referencia', 100)->nullable(); // No. autorización, depósito, voucher
            $table->string('banco_origen', 100)->nullable();
            $table->unsignedBigInteger('user_id')->nullable(); // Cajero / usuario que registró el pago
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_factura')->references('id_factura')->on('facturas')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('factura_pagos');
    }
};
