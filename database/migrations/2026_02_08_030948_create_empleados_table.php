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
        Schema::create('empleados', function (Blueprint $table) {
        $table->id('id_empleado');

        $table->unsignedBigInteger('id_puesto');

        $table->string('cedula', 20)->unique();
        $table->string('nombre', 100);
        $table->string('apellido', 100);
        $table->string('telefono', 20)->nullable();
        $table->string('email', 100)->nullable();

        $table->date('fecha_ingreso')->nullable();
        $table->boolean('activo')->default(true);

        $table->timestamps();

        $table->foreign('id_puesto')
              ->references('id_puesto')
              ->on('puestos')
              ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
