<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Vacunacion;
use App\Notifications\RecordatorioVacuna;
use Carbon\Carbon;

class SendVaccineReminders extends Command
{
    protected $signature = 'app:send-vaccine-reminders';
    protected $description = 'Envía recordatorios automáticos de vacunas próximas a vencer';

    public function handle(): int
    {
        $today = Carbon::today();
        $in3Days = Carbon::today()->addDays(3);
        $in1Day = Carbon::today()->addDays(1);

        $vacunaciones = Vacunacion::with(['mascota.cliente', 'vacuna'])
            ->whereNotNull('proxima_fecha')
            ->where('estado_vacuna', '!=', 'confirmada')
            ->where('estado_vacuna', '!=', 'cancelada')
            ->get();

        $sentCount = 0;

        foreach ($vacunaciones as $vac) {
            $proxima = Carbon::parse($vac->proxima_fecha);
            $cliente = $vac->mascota?->cliente;

            if (!$cliente || !$cliente->email) {
                continue;
            }

            // Alerta 3 Días antes
            if ($proxima->isSameDay($in3Days) && !$vac->recordatorio_3_dias) {
                $cliente->notify(new RecordatorioVacuna($vac));
                $vac->update([
                    'recordatorio_3_dias' => true,
                    'ultimo_recordatorio' => now(),
                ]);
                $sentCount++;
            }
            // Alerta 1 Día antes
            elseif ($proxima->isSameDay($in1Day) && !$vac->recordatorio_1_dia) {
                $cliente->notify(new RecordatorioVacuna($vac));
                $vac->update([
                    'recordatorio_1_dia' => true,
                    'ultimo_recordatorio' => now(),
                ]);
                $sentCount++;
            }
            // Alerta Mismo Día
            elseif ($proxima->isSameDay($today) && !$vac->recordatorio_mismo_dia) {
                $cliente->notify(new RecordatorioVacuna($vac));
                $vac->update([
                    'recordatorio_mismo_dia' => true,
                    'ultimo_recordatorio' => now(),
                ]);
                $sentCount++;
            }
        }

        $this->info("Se enviaron {$sentCount} recordatorios de vacunación.");
        return Command::SUCCESS;
    }
}
