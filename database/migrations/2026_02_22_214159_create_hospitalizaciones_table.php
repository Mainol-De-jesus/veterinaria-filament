<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hospitalizaciones', function (Blueprint $table) {

            $table->id('id_hospitalizacion');

            $table->foreignId('id_mascota')
                ->constrained('mascotas', 'id_mascota')
                ->cascadeOnDelete();

            $table->foreignId('id_cliente')
                ->constrained('clientes', 'id_cliente')
                ->cascadeOnDelete();

           $table->foreignId('id_empleado')
            ->constrained('empleados', 'id_empleado')
            ->cascadeOnDelete();


            $table->dateTime('fecha_ingreso');
            $table->dateTime('fecha_alta')->nullable();

            $table->text('motivo_ingreso');
            $table->text('diagnostico')->nullable();
            $table->text('tratamiento')->nullable();

            $table->decimal('peso_ingreso', 6, 2)->nullable();
            $table->decimal('temperatura_ingreso', 4, 2)->nullable();

            $table->string('sala')->nullable();
            $table->string('jaula')->nullable();

            $table->enum('tipo', ['postquirurgica','cuidados_intensivos','observacion'])
                ->default('observacion');

            $table->enum('estado', ['activa','alta','fallecido','cancelada'])
                ->default('activa');

            $table->decimal('costo_estimado', 10, 2)->nullable();
            $table->decimal('costo_final', 10, 2)->nullable();

            $table->boolean('autorizacion_firmada')->default(false);

            $table->text('observaciones')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospitalizaciones');
    }
};
