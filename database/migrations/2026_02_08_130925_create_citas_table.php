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
        Schema::create('citas', function (Blueprint $table) {
            $table->id('id_cita');

        $table->foreignId('id_mascota')
              ->constrained('mascotas', 'id_mascota')
              ->cascadeOnDelete();

        $table->foreignId('id_empleado') // veterinario
              ->constrained('empleados', 'id_empleado')
              ->restrictOnDelete();

        $table->dateTime('fecha_hora');
        $table->string('motivo')->nullable();

        $table->enum('estado', [
            'Pendiente',
            'Confirmada',
            'Cancelada',
            'Atendida'
        ])->default('Pendiente');

        // 🔐 Auditoría del sistema
        $table->foreignId('created_by')->nullable()->constrained('users');
        $table->foreignId('updated_by')->nullable()->constrained('users');
        $table->foreignId('deleted_by')->nullable()->constrained('users');

        $table->timestamps();
        $table->softDeletes(); // ← ESTA LÍNEA

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
