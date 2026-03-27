<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class EnviarRecordatoriosVacunas extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'enviar-recordatorios-vacunas';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
         $vacunas = \App\Models\Vacunacion::with('mascota.cliente')
        ->whereDate('proxima_fecha', now()->addDays(3))
        ->where('recordatorio_3_dias', false)
        ->get();

    foreach ($vacunas as $vac) {

        $cliente = $vac->mascota->cliente;

        if ($cliente && $cliente->email) {
            $cliente->notify(new \App\Notifications\RecordatorioVacuna($vac));

            $vac->update([
                'recordatorio_3_dias' => true,
                'ultimo_recordatorio' => now()
            ]);
        }
    }

    $this->info('Recordatorios enviados correctamente.');
    }
}
