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
        Schema::create('cirugias', function (Blueprint $table) {

    $table->id('id_cirugia');

    $table->foreignId('id_mascota')
        ->constrained('mascotas', 'id_mascota')
        ->cascadeOnDelete();

    $table->foreignId('id_hospitalizacion')
        ->nullable()
        ->constrained('hospitalizaciones', 'id_hospitalizacion')
        ->nullOnDelete();

   $table->foreignId('id_empleado')
    ->constrained('empleados', 'id_empleado')
    ->cascadeOnDelete();


    $table->dateTime('fecha_cirugia');
    $table->integer('duracion_minutos')->nullable();

    $table->string('tipo_cirugia');

    $table->text('diagnostico_preoperatorio')->nullable();
    $table->text('diagnostico_postoperatorio')->nullable();

    $table->string('anestesia_utilizada')->nullable();
    $table->text('medicacion_postoperatoria')->nullable();

    $table->text('complicaciones')->nullable();

    $table->enum('estado', [
        'programada',
        'en_proceso',
        'finalizada',
        'cancelada'
    ])->default('programada');

    $table->decimal('costo', 10, 2)->nullable();

    $table->boolean('consentimiento_firmado')->default(false);

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cirugias');
    }
};
