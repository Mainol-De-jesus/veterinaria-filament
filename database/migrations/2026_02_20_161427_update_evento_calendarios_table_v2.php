<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::table('evento_calendarios', function (Blueprint $table) {

        $table->dateTime('fecha_inicio')->nullable()->after('fecha');
        $table->dateTime('fecha_fin')->nullable()->after('fecha_inicio');

        $table->enum('prioridad', [
            'normal',
            'alta',
            'urgente'
        ])->default('normal');

        $table->enum('estado_evento', [
            'programado',
            'confirmado',
            'completado',
            'cancelado',
            'no_asistio'
        ])->default('programado');
    });
}

public function down(): void
{
    Schema::table('evento_calendarios', function (Blueprint $table) {

        $table->dropColumn([
            'fecha_inicio',
            'fecha_fin',
            'prioridad',
            'estado_evento'
        ]);
    });
}

};
