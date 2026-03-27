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
        Schema::create('evolucions', function (Blueprint $table) {
                $table->id('id_evolucion');

    $table->unsignedBigInteger('id_consulta');
    $table->foreign('id_consulta')
        ->references('id_consulta')
        ->on('consultas')
        ->cascadeOnDelete();

    $table->dateTime('fecha_hora');

    $table->text('descripcion');
    $table->text('cambios_tratamiento')->nullable();
    $table->text('respuesta_paciente')->nullable();

    // Signos vitales opcionales
    $table->decimal('peso', 5, 2)->nullable();
    $table->decimal('temperatura', 4, 1)->nullable();
    $table->integer('frecuencia_cardiaca')->nullable();
    $table->integer('frecuencia_respiratoria')->nullable();

    $table->string('estado_clinico')->nullable();

    // Auditoría
    $table->foreignId('created_by')->nullable()->constrained('users');
    $table->foreignId('updated_by')->nullable()->constrained('users');
    $table->foreignId('deleted_by')->nullable()->constrained('users');

    $table->timestamps();
    $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evolucions');
    }
};
