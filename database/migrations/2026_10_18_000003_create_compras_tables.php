<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compras', function (Blueprint $table) {
            $table->id('id_compra');
            $table->string('numero_compra', 50)->unique();
            $table->string('numero_factura_proveedor', 100)->nullable();
            $table->unsignedBigInteger('id_proveedor');
            $table->unsignedBigInteger('id_empleado')->nullable();
            $table->date('fecha_compra');
            $table->decimal('subtotal', 12, 2)->default(0.00);
            $table->decimal('impuesto', 12, 2)->default(0.00);
            $table->decimal('total', 12, 2)->default(0.00);
            $table->string('estado', 30)->default('recibida'); // 'pendiente', 'recibida', 'anulada'
            $table->string('metodo_pago', 50)->default('efectivo'); // 'efectivo', 'transferencia', 'credito', 'cheque'
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('id_proveedor')->references('id_proveedor')->on('proveedores')->onDelete('restrict');
            $table->foreign('id_empleado')->references('id_empleado')->on('empleados')->nullOnDelete();
        });

        Schema::create('compra_detalles', function (Blueprint $table) {
            $table->id('id_compra_detalle');
            $table->unsignedBigInteger('id_compra');
            $table->unsignedBigInteger('id_producto');
            $table->integer('cantidad')->default(1);
            $table->decimal('precio_unitario', 12, 2)->default(0.00);
            $table->decimal('subtotal', 12, 2)->default(0.00);
            $table->string('lote', 100)->nullable();
            $table->date('fecha_vencimiento')->nullable();
            $table->timestamps();

            $table->foreign('id_compra')->references('id_compra')->on('compras')->cascadeOnDelete();
            $table->foreign('id_producto')->references('id_producto')->on('productos')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compra_detalles');
        Schema::dropIfExists('compras');
    }
};
