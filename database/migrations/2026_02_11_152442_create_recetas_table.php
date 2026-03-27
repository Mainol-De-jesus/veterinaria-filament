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
        Schema::create('recetas', function (Blueprint $table) {
               $table->id('id_receta');

    // FK correcta
    $table->unsignedBigInteger('id_consulta');
    $table->foreign('id_consulta')
        ->references('id_consulta')
        ->on('consultas')
        ->cascadeOnDelete();

    // Prescripción
    $table->string('medicamento');
    $table->decimal('dosis', 8, 2);
    $table->string('unidad_medida');
    $table->string('via_administracion')->nullable();

    // Frecuencia
    $table->integer('frecuencia_valor');
    $table->enum('frecuencia_tipo', ['horas', 'dias', 'semanas']);

    // Duración
    $table->date('fecha_inicio')->nullable();
    $table->date('fecha_fin')->nullable();
    $table->integer('duracion_dias')->nullable();

    // Indicaciones
    $table->text('indicaciones')->nullable();
    $table->text('observaciones')->nullable();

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
        Schema::dropIfExists('recetas');
    }
};
