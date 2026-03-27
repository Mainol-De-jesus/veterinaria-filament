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
        Schema::create('mascotas', function (Blueprint $table) {
         $table->id('id_mascota');

        $table->unsignedBigInteger('id_cliente');
        $table->unsignedBigInteger('id_raza');

        $table->string('nombre', 50);
        $table->enum('sexo', ['M', 'H']);
        $table->string('color', 50)->nullable();
        $table->date('fecha_nacimiento')->nullable();
        $table->decimal('peso', 5, 2)->nullable();

        $table->timestamps();

        $table->foreign('id_cliente')
              ->references('id_cliente')
              ->on('clientes')
              ->cascadeOnDelete();

        $table->foreign('id_raza')
              ->references('id_raza')
              ->on('razas')
              ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};
