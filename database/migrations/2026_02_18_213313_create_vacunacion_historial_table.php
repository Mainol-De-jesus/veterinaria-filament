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
        Schema::create('vacunacion_historial', function (Blueprint $table) {
           $table->id();

    $table->unsignedBigInteger('id_vacunacion');
    $table->date('fecha_anterior');
    $table->date('fecha_nueva');
    $table->string('motivo')->nullable();
    $table->unsignedBigInteger('usuario_id')->nullable();

    $table->timestamps();

    $table->foreign('id_vacunacion')
          ->references('id_vacunacion')
          ->on('vacunaciones')
          ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacunacion_historial');
    }
};
