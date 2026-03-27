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
        Schema::create('consulta_archivos', function (Blueprint $table) {
                 $table->id('id_archivo');

    $table->unsignedBigInteger('id_consulta');
    $table->foreign('id_consulta')
        ->references('id_consulta')
        ->on('consultas')
        ->cascadeOnDelete();

    // Tipo clínico
    $table->enum('tipo', [
        'laboratorio',
        'rayos_x',
        'ecografia',
        'foto',
        'pdf',
        'resultado',
    ]);

    // Archivo
    $table->string('archivo');
    $table->string('nombre_original');
    $table->unsignedBigInteger('tamano')->nullable();
    $table->string('mime_type')->nullable();

    // Datos clínicos
    $table->text('descripcion')->nullable();
    $table->date('fecha_estudio')->nullable();

    // Auditoría
    $table->foreignId('created_by')->nullable()->constrained('users');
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
        Schema::dropIfExists('consulta_archivos');
    }
};
