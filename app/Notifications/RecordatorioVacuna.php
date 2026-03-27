<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class RecordatorioVacuna extends Notification
{
    use Queueable;

    public $vacunacion;

    public function __construct($vacunacion)
    {
        $this->vacunacion = $vacunacion;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $url = route('confirmar.vacuna', $this->vacunacion->token_confirmacion);

        return (new MailMessage)
            ->subject('Recordatorio de Vacunación')
            ->greeting('Hola ' . $notifiable->nombre)
            ->line('Le recordamos la vacunación de su mascota:')
            ->line('Mascota: ' . $this->vacunacion->mascota->nombre)
            ->line('Fecha: ' . $this->vacunacion->proxima_fecha)
            ->action('Confirmar Cita', $url)
            ->line('Gracias por confiar en nuestra clínica veterinaria.');
    }
}