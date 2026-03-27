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
       Schema::create('evento_calendarios', function (Blueprint $table) {
    $table->id();

    // 👇 IMPORTANTE: mismo tipo que id_mascota
    $table->unsignedBigInteger('mascota_id');
    $table->unsignedBigInteger('cliente_id');
    $table->unsignedBigInteger('usuario_id');

    $table->string('tipo');
    $table->string('titulo');

    $table->date('fecha');
    $table->time('hora')->nullable();

    $table->string('estado')->default('vigente');
    $table->text('observaciones')->nullable();

    $table->timestamps();

    // 👇 LLAVES FORÁNEAS CORRECTAS
    $table->foreign('mascota_id')
          ->references('id_mascota')
          ->on('mascotas')
          ->cascadeOnDelete();

    $table->foreign('cliente_id')
          ->references('id_cliente')
          ->on('clientes')
          ->cascadeOnDelete();

    $table->foreign('usuario_id')
          ->references('id')
          ->on('users')
          ->cascadeOnDelete();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evento_calendarios');
    }
};
