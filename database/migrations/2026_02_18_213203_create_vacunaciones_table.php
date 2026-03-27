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
        Schema::create('vacunaciones', function (Blueprint $table) {
            $table->id('id_vacunacion');

    $table->unsignedBigInteger('id_mascota');
    $table->unsignedBigInteger('id_vacuna');
    $table->unsignedBigInteger('id_consulta')->nullable();

    $table->date('fecha_aplicacion');
    $table->date('proxima_fecha')->nullable();

    $table->decimal('peso', 5, 2)->nullable();
    $table->decimal('temperatura', 4, 1)->nullable();

    $table->text('observaciones')->nullable();

    // control avanzado
    $table->boolean('confirmado')->default(false);
    $table->dateTime('fecha_confirmacion')->nullable();
    $table->string('metodo_confirmacion')->nullable(); // whatsapp, llamada, web

    $table->boolean('estado')->default(true);

    $table->timestamps();

    // Relaciones
    $table->foreign('id_mascota')->references('id_mascota')->on('mascotas')->cascadeOnDelete();
    $table->foreign('id_vacuna')->references('id_vacuna')->on('vacunas');
    $table->foreign('id_consulta')->references('id_consulta')->on('consultas')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacunaciones');
    }
};
