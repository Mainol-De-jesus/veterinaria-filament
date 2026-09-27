<?php

namespace App\Console\Commands;

use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Empresa;
use Illuminate\Console\Command;

class NormalizarDatosContactoCommand extends Command
{
    protected $signature = 'veterinaria:normalizar-datos';
    protected $description = 'Normaliza y limpia cédulas y teléfonos existentes en la base de datos eliminando guiones y caracteres no numéricos';

    public function handle(): int
    {
        $this->info('Iniciando normalización de datos...');

        // 1. Clientes
        $clientes = Cliente::all();
        foreach ($clientes as $cliente) {
            $cedulaLimpia = preg_replace('/\D/', '', (string) $cliente->cedula);
            $telefonoLimpio = preg_replace('/\D/', '', (string) $cliente->telefono);

            // Si excede 11 por error de tipeo previo en prueba, truncar a 11
            if (strlen($cedulaLimpia) > 11) {
                $cedulaLimpia = substr($cedulaLimpia, 0, 11);
            }

            if (strlen($telefonoLimpio) > 10) {
                $telefonoLimpio = substr($telefonoLimpio, 0, 10);
            }

            $cliente->update([
                'cedula'   => $cedulaLimpia,
                'telefono' => $telefonoLimpio ?: null,
            ]);

            $this->line("Cliente ID #{$cliente->id_cliente}: Cédula={$cedulaLimpia}, Tel={$telefonoLimpio}");
        }

        // 2. Empleados
        $empleados = Empleado::all();
        foreach ($empleados as $empleado) {
            $cedulaLimpia = preg_replace('/\D/', '', (string) $empleado->cedula);
            $telefonoLimpio = preg_replace('/\D/', '', (string) $empleado->telefono);

            if (strlen($cedulaLimpia) > 11) {
                $cedulaLimpia = substr($cedulaLimpia, 0, 11);
            }

            if (strlen($telefonoLimpio) > 10) {
                $telefonoLimpio = substr($telefonoLimpio, 0, 10);
            }

            $empleado->update([
                'cedula'   => $cedulaLimpia,
                'telefono' => $telefonoLimpio ?: null,
            ]);

            $this->line("Empleado ID #{$empleado->id_empleado}: Cédula={$cedulaLimpia}, Tel={$telefonoLimpio}");
        }

        // 3. Empresas
        $empresas = Empresa::all();
        foreach ($empresas as $empresa) {
            $tel = preg_replace('/\D/', '', (string) $empresa->telefono);
            $telSec = preg_replace('/\D/', '', (string) $empresa->telefono_secundario);
            $cel = preg_replace('/\D/', '', (string) $empresa->celular_whatsapp);
            $rnc = preg_replace('/\D/', '', (string) $empresa->rnc);

            $empresa->update([
                'telefono'            => substr($tel, 0, 10) ?: null,
                'telefono_secundario' => substr($telSec, 0, 10) ?: null,
                'celular_whatsapp'    => substr($cel, 0, 10) ?: null,
                'rnc'                 => substr($rnc, 0, 11) ?: null,
            ]);

            $this->line("Empresa ID #{$empresa->id}: Tel={$tel}, RNC={$rnc}");
        }

        $this->info('¡Normalización completada exitosamente!');
        return Command::SUCCESS;
    }
}
