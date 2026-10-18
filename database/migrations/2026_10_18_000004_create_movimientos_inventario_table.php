<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->id('id_movimiento');
            $table->unsignedBigInteger('id_producto');
            $table->string('tipo_movimiento', 30); // 'entrada', 'salida', 'ajuste'
            $table->string('motivo', 50);          // 'compra', 'venta', 'ajuste_manual', 'merma', 'vencimiento', 'devolucion', 'inventario_inicial'
            $table->integer('cantidad');           // Cantidad de unidades
            $table->integer('stock_anterior');
            $table->integer('stock_nuevo');
            $table->decimal('costo_unitario', 12, 2)->nullable();
            $table->string('referencia_tipo', 100)->nullable(); // e.g. App\Models\Compra, App\Models\Factura
            $table->unsignedBigInteger('referencia_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->foreign('id_producto')->references('id_producto')->on('productos')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['referencia_tipo', 'referencia_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
    }
};
