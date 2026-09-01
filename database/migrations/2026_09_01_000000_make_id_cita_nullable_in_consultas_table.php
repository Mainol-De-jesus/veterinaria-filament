<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultas', function (Blueprint $table) {
            $table->dropForeign(['id_cita']);
            $table->unsignedBigInteger('id_cita')->nullable()->change();
            $table->foreign('id_cita')->references('id_cita')->on('citas')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('consultas', function (Blueprint $table) {
            $table->dropForeign(['id_cita']);
            $table->unsignedBigInteger('id_cita')->nullable(false)->change();
            $table->foreign('id_cita')->references('id_cita')->on('citas')->cascadeOnDelete();
        });
    }
};
