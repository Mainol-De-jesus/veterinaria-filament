@php
    $user = auth()->user();
    $hasQuickLinks = $user?->hasAnyPermission([
        'ver_citas',
        'crear_citas',
        'ver_facturas',
        'crear_facturas',
        'ver_vacunaciones',
        'crear_vacunaciones',
        'ver_clientes',
        'crear_clientes',
        'ver_mascotas',
        'crear_mascotas',
        'ver_consultas',
        'crear_consultas',
        'ver_cirugias',
        'crear_cirugias',
        'ver_hospitalizaciones',
        'crear_hospitalizaciones',
        'ver_productos',
        'crear_productos',
        'ver_compras',
        'crear_compras',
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

                @can('ver_citas')
                    @can('crear_citas')
                        <x-filament::dropdown.list.item
                            :href="\App\Filament\Resources\Citas\CitaResource::getUrl('index')"
                            icon="heroicon-m-calendar-days"
                            tag="a"
                        >
                            Nueva cita
                        </x-filament::dropdown.list.item>
                    @endcan
                @endcan

                @can('ver_clientes')
                    <x-filament::dropdown.list.item
                        :href="\App\Filament\Resources\Clientes\ClienteResource::getUrl('index')"
                        icon="heroicon-m-user-group"
                        tag="a"
                    >
                        Clientes
                    </x-filament::dropdown.list.item>
                @endcan

                @can('ver_clientes')
                    @can('crear_clientes')
                        <x-filament::dropdown.list.item
                            :href="\App\Filament\Resources\Clientes\ClienteResource::getUrl('index')"
                            icon="heroicon-m-user-plus"
                            tag="a"
                        >
                            Registrar cliente
                        </x-filament::dropdown.list.item>
                    @endcan
                @endcan

                @can('ver_mascotas')
                    <x-filament::dropdown.list.item
                        :href="\App\Filament\Resources\Mascotas\MascotaResource::getUrl('index')"
                        icon="heroicon-m-heart"
                        tag="a"
                    >
                        Mascotas
                    </x-filament::dropdown.list.item>
                @endcan

                @can('ver_mascotas')
                    @can('crear_mascotas')
                        <x-filament::dropdown.list.item
                            :href="\App\Filament\Resources\Mascotas\MascotaResource::getUrl('index')"
                            icon="heroicon-m-plus"
                            tag="a"
                        >
                            Registrar mascota
                        </x-filament::dropdown.list.item>
                    @endcan
                @endcan

                @can('ver_consultas')
                    <x-filament::dropdown.list.item
                        :href="\App\Filament\Resources\Consultas\ConsultaResource::getUrl('index')"
                        icon="heroicon-m-heart"
                        tag="a"
                    >
                        Consultas
                    </x-filament::dropdown.list.item>
                @endcan

                @can('ver_consultas')
                    @can('crear_consultas')
                        <x-filament::dropdown.list.item
                            :href="\App\Filament\Resources\Consultas\ConsultaResource::getUrl('index')"
                            icon="heroicon-m-clipboard-document-check"
                            tag="a"
                        >
                            Iniciar consulta
                        </x-filament::dropdown.list.item>
                    @endcan
                @endcan

                @can('ver_vacunaciones')
                    <x-filament::dropdown.list.item
                        :href="\App\Filament\Resources\Vacunacions\VacunacionResource::getUrl('index')"
                        icon="heroicon-m-shield-check"
                        tag="a"
                    >
                        Vacunaciones
                    </x-filament::dropdown.list.item>
                @endcan

                @can('ver_vacunaciones')
                    @can('crear_vacunaciones')
                        <x-filament::dropdown.list.item
                            :href="\App\Filament\Resources\Vacunacions\VacunacionResource::getUrl('index')"
                            icon="heroicon-m-plus"
                            tag="a"
                        >
                            Registrar vacunación
                        </x-filament::dropdown.list.item>
                    @endcan
                @endcan

                @can('ver_productos')
                    <x-filament::dropdown.list.item
                        :href="\App\Filament\Resources\Productos\ProductoResource::getUrl('index')"
                        icon="heroicon-m-building-storefront"
                        tag="a"
                    >
                        Inventario
                    </x-filament::dropdown.list.item>
                @endcan

                @can('ver_productos')
                    @can('crear_productos')
                        <x-filament::dropdown.list.item
                            :href="\App\Filament\Resources\Productos\ProductoResource::getUrl('index')"
                            icon="heroicon-m-plus"
                            tag="a"
                        >
                            Registrar producto
                        </x-filament::dropdown.list.item>
                    @endcan
                @endcan

                @can('ver_compras')
                    <x-filament::dropdown.list.item
                        :href="\App\Filament\Resources\Compras\CompraResource::getUrl('index')"
                        icon="heroicon-m-shopping-cart"
                        tag="a"
                    >
                        Compras
                    </x-filament::dropdown.list.item>
                @endcan

                @can('ver_compras')
                    @can('crear_compras')
                        <x-filament::dropdown.list.item
                            :href="\App\Filament\Resources\Compras\CompraResource::getUrl('create')"
                            icon="heroicon-m-shopping-bag"
                            tag="a"
                        >
                            Registrar compra
                        </x-filament::dropdown.list.item>
                    @endcan
                @endcan

                @can('ver_hospitalizaciones')
                    <x-filament::dropdown.list.item
                        :href="\App\Filament\Resources\Hospitalizacions\HospitalizacionResource::getUrl('index')"
                        icon="heroicon-m-home-modern"
                        tag="a"
                    >
                        Hospitalizaciones
                    </x-filament::dropdown.list.item>
                @endcan

                @can('ver_hospitalizaciones')
                    @can('crear_hospitalizaciones')
                        <x-filament::dropdown.list.item
                            :href="\App\Filament\Resources\Hospitalizacions\HospitalizacionResource::getUrl('index')"
                            icon="heroicon-m-plus"
                            tag="a"
                        >
                            Ingresar a hospitalización
                        </x-filament::dropdown.list.item>
                    @endcan
                @endcan

                @can('ver_cirugias')
                    <x-filament::dropdown.list.item
                        :href="\App\Filament\Resources\Cirugias\CirugiasResource::getUrl('index')"
                        icon="heroicon-m-beaker"
                        tag="a"
                    >
                        Cirugías
                    </x-filament::dropdown.list.item>
                @endcan

                @can('ver_cirugias')
                    @can('crear_cirugias')
                        <x-filament::dropdown.list.item
                            :href="\App\Filament\Resources\Cirugias\CirugiasResource::getUrl('index')"
                            icon="heroicon-m-plus"
                            tag="a"
                        >
                            Programar cirugía
                        </x-filament::dropdown.list.item>
                    @endcan
                @endcan

                @can('ver_facturas')
                    <x-filament::dropdown.list.item
                        :href="\App\Filament\Resources\Facturas\FacturaResource::getUrl('index')"
                        icon="heroicon-m-document-text"
                        tag="a"
                    >
                        Facturas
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
