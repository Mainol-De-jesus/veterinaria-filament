<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recetas', function (Blueprint $table) {
            // La columna id_producto puede que ya exista. Solo añadimos la FK.
            if (!Schema::hasColumn('recetas', 'id_producto')) {
                $table->unsignedBigInteger('id_producto')->nullable()->after('id_consulta');
            }
            $table->foreign('id_producto')->references('id_producto')->on('productos')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('recetas', function (Blueprint $table) {
            $table->dropForeign(['id_producto']);
            if (Schema::hasColumn('recetas', 'id_producto')) {
                $table->dropColumn('id_producto');
            }
        });
    }
};
