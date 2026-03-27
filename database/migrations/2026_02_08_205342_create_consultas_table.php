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
        Schema::create('consultas', function (Blueprint $table) {
             $table->id('id_consulta');

        // Relaciones clínicas
        $table->unsignedBigInteger('id_cita');
        $table->unsignedBigInteger('id_mascota');
        $table->unsignedBigInteger('id_empleado');

        $table->foreign('id_cita')->references('id_cita')->on('citas')->cascadeOnDelete();
        $table->foreign('id_mascota')->references('id_mascota')->on('mascotas')->cascadeOnDelete();
        $table->foreign('id_empleado')->references('id_empleado')->on('empleados')->cascadeOnDelete();

        // Signos vitales
        $table->decimal('peso', 5, 2)->nullable();
        $table->decimal('temperatura', 4, 1)->nullable();
        $table->integer('frecuencia_cardiaca')->nullable();
        $table->integer('frecuencia_respiratoria')->nullable();

        // Historia médica
        $table->text('anamnesis')->nullable();
        $table->text('examen_fisico')->nullable();

        // Diagnóstico
        $table->text('diagnostico_presuntivo')->nullable();
        $table->text('diagnostico_definitivo')->nullable();

        // Tratamiento
        $table->text('tratamiento')->nullable();
        $table->text('observaciones')->nullable();

        // Estado clínico
        $table->string('estado')->default('abierta');

        // Auditoría
        $table->unsignedBigInteger('created_by')->nullable();
        $table->unsignedBigInteger('updated_by')->nullable();
        $table->unsignedBigInteger('deleted_by')->nullable();

        $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        $table->foreign('updated_by')->references('id')->on('users')->nullOnDelete();
        $table->foreign('deleted_by')->references('id')->on('users')->nullOnDelete();

        $table->timestamps();
        $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultas');
    }
};
