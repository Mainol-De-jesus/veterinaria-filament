@php
    $user = auth()->user();
    $hasQuickLinks = $user?->hasAnyPermission([
        'ver_citas',
        'ver_consultas',
        'ver_mascotas',
        'crear_facturas',
    ]) ?? false;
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
                        tag="a"
                    >
                        Agenda de citas
                    </x-filament::dropdown.list.item>
                @endcan

                @can('ver_consultas')
                    <x-filament::dropdown.list.item
                        :href="\App\Filament\Resources\Consultas\ConsultaResource::getUrl('index')"
                        icon="heroicon-m-clipboard-document-check"
                        tag="a"
                    >
                        Consultas
                    </x-filament::dropdown.list.item>
                @endcan

                @can('ver_mascotas')
                    <x-filament::dropdown.list.item
                        :href="\App\Filament\Resources\Mascotas\MascotaResource::getUrl('index')"
                        icon="heroicon-m-heart"
                        tag="a"
                    >
                        Pacientes
                    </x-filament::dropdown.list.item>
                @endcan

                @can('crear_facturas')
                    <x-filament::dropdown.list.item
                        :href="\App\Filament\Resources\Facturas\FacturaResource::getUrl('create')"
                        icon="heroicon-m-document-plus"
                        tag="a"
                    >
                        Nueva factura
                    </x-filament::dropdown.list.item>
                @endcan
            </x-filament::dropdown.list>
        </x-filament::dropdown>
    @endif
</div>
