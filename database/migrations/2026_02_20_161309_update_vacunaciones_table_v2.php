<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vacunaciones', function (Blueprint $table) {

            // ⏰ Hora y duración real
            $table->time('hora_aplicacion')->nullable()->after('fecha_aplicacion');
            $table->integer('duracion_minutos')->default(15)->after('hora_aplicacion');

            // 🏥 Estado clínico profesional
            $table->enum('estado_vacuna', [
                'pendiente',
                'confirmada',
                'aplicada',
                'vencida',
                'cancelada',
                'reagendada'
            ])->default('pendiente')->after('estado');

            // 🔔 Control de recordatorios automáticos
            $table->boolean('recordatorio_3_dias')->default(false);
            $table->boolean('recordatorio_1_dia')->default(false);
            $table->boolean('recordatorio_mismo_dia')->default(false);
            $table->dateTime('ultimo_recordatorio')->nullable();

            // 🔐 Token para confirmación por link
            $table->string('token_confirmacion')->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('vacunaciones', function (Blueprint $table) {

            $table->dropColumn([
                'hora_aplicacion',
                'duracion_minutos',
                'estado_vacuna',
                'recordatorio_3_dias',
                'recordatorio_1_dia',
                'recordatorio_mismo_dia',
                'ultimo_recordatorio',
                'token_confirmacion',
            ]);
        });
    }
};
