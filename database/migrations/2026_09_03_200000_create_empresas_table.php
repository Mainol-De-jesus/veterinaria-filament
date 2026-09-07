<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            
            // Datos Generales e Identificación Legal
            $table->string('nombre_comercial', 190);
            $table->string('razon_social', 190);
            $table->string('rnc', 50)->unique();
            $table->string('registro_mercantil', 50)->nullable();
            $table->string('eslogan', 190)->nullable();
            
            // Imagen e Identidad de Marca
            $table->string('logo')->nullable();
            
            // Contacto y Comunicaciones
            $table->string('telefono', 30);
            $table->string('telefono_secundario', 30)->nullable();
            $table->string('celular_whatsapp', 30)->nullable();
            $table->string('correo', 100);
            $table->string('correo_facturacion', 100)->nullable();
            $table->string('sitio_web', 190)->nullable();
            
            // Ubicación Física y Fiscal
            $table->text('direccion');
            $table->string('sector', 100)->nullable();
            $table->string('ciudad', 100)->nullable();
            $table->string('provincia', 100)->nullable();
            $table->string('codigo_postal', 20)->nullable();
            $table->string('pais', 100)->default('República Dominicana');
            
            // Configuración Fiscal, Moneda y Facturación
            $table->string('moneda_simbolo', 10)->default('RD$');
            $table->string('moneda_codigo', 10)->default('DOP');
            $table->string('impuesto_nombre', 20)->default('ITBIS');
            $table->decimal('impuesto_porcentaje', 5, 2)->default(18.00);
            $table->text('pie_factura')->nullable();
            
            // Horarios y Redes Sociales
            $table->string('horario_atencion', 190)->nullable();
            $table->string('facebook', 190)->nullable();
            $table->string('instagram', 190)->nullable();
            $table->string('tiktok', 190)->nullable();
            
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empresas');
    }
};
