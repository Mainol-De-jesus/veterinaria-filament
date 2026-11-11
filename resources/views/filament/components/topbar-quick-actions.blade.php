@php
    $user = auth()->user();
    $hasQuickLinks = $user?->hasAnyPermission(['ver_citas', 'crear_facturas', 'crear_vacunaciones']) ?? false;
@endphp

<div class="flex items-center gap-3">
    <div class="hidden text-right sm:block">
        <p class="text-xs font-medium text-gray-600 dark:text-gray-300">
            {{ now()->locale('es')->translatedFormat('l, d F') }}
        </p>
        @if ($hasQuickLinks)
            <p class="text-[11px] text-gray-400 dark:text-gray-500">Accesos rápidos</p>
        @endif
    </div>

    @if ($hasQuickLinks)
        <x-filament::dropdown placement="bottom-end">
            <x-slot name="trigger">
                <x-filament::button
                    color="gray"
                    icon="heroicon-m-bolt"
                    size="sm"
                    outlined
                >
                    Atajos
                </x-filament::button>
            </x-slot>

            <x-filament::dropdown.list>
                @can('ver_citas')
                    <x-filament::dropdown.list.item
                        :href="\App\Filament\Resources\Citas\CitaResource::getUrl('index')"
                        icon="heroicon-m-calendar-days"
                    >
                        Agenda de citas
                    </x-filament::dropdown.list.item>
                @endcan

                @can('crear_facturas')
                    <x-filament::dropdown.list.item
                        :href="\App\Filament\Resources\Facturas\FacturaResource::getUrl('create')"
                        icon="heroicon-m-document-plus"
                    >
                        Nueva factura
                    </x-filament::dropdown.list.item>
                @endcan

                @can('crear_vacunaciones')
                    <x-filament::dropdown.list.item
                        :href="\App\Filament\Resources\Vacunacions\VacunacionResource::getUrl('index')"
                        icon="heroicon-m-shield-check"
                    >
                        Registrar vacunación
                    </x-filament::dropdown.list.item>
                @endcan
            </x-filament::dropdown.list>
        </x-filament::dropdown>
    @endif
</div>
