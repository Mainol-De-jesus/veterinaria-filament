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
        Schema::create('vacunas', function (Blueprint $table) {

            $table->id('id_vacuna');

            $table->string('nombre');

            $table->text('descripcion')->nullable();

            // 🔹 Relación con tabla especies
            $table->foreignId('id_especie')
                  ->constrained('especies', 'id_especie')
                  ->cascadeOnDelete();

            // 🔹 Dosis numérica
            $table->decimal('dosis', 8, 2)->nullable();

            // 🔹 Unidad de medida
            $table->enum('unidad_medida', ['ml','mg','g','ui','mcg'])->default('ml');

            // 🔹 Edad recomendada en días
            $table->integer('edad_recomendada')->nullable();

            // 🔹 Intervalo de refuerzo en días
            $table->integer('intervalo_refuerzo_dias')->nullable();

            $table->boolean('estado')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacunas');
    }
};
