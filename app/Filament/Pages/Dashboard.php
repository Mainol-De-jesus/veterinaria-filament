<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Panel de control';

    public function getHeading(): string|Htmlable|null
    {
        $name = auth()->user()?->name ?? 'usuario';

        return "Hola, {$name} 👋. Bienvenido al panel de control";
    }

    public function getColumns(): int|array
    {
        return ['default' => 1, 'xl' => 12];
    }
}
