<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id('id_categoria');
            $table->string('nombre', 100)->unique();
            $table->string('icono', 10)->default('📦')->comment('Emoji representativo');
            $table->string('color', 30)->default('gray')->comment('Color badge: gray, primary, success, warning, danger, info');
            $table->text('descripcion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
