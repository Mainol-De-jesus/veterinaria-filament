<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Permission;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Información del Rol')
                ->schema([
                    TextInput::make('name')
                        ->label('Nombre del Rol')
                        ->placeholder('Ej: Asistente Veterinario')
                        ->required()
                        ->unique('roles', 'name', ignoreRecord: true)
                        ->maxLength(100),
                ]),

            Section::make('Asignación de Permisos por Módulo')
                ->description('Selecciona los privilegios de acceso que tendrán los usuarios con este rol.')
                ->schema([
                    Grid::make(2)->schema([
                        Section::make('🐾 Pacientes & Clientes')
                            ->schema([
                                CheckboxList::make('permissions')
                                    ->relationship('permissions', 'name')
                                    ->options(
                                        Permission::query()
                                            ->whereIn('name', [
                                                'ver_clientes', 'crear_clientes', 'editar_clientes', 'eliminar_clientes',
                                                'ver_mascotas', 'crear_mascotas', 'editar_mascotas', 'eliminar_mascotas',
                                                'imprimir_carnet',
                                            ])
                                            ->pluck('name', 'id')
                                    )
                                    ->columns(1)
                                    ->label('Permisos del Módulo'),
                            ])
                            ->columnSpan(1),

                        Section::make('🩺 Área Médica & Clínica')
                            ->schema([
                                CheckboxList::make('permissions')
                                    ->relationship('permissions', 'name')
                                    ->options(
                                        Permission::query()
                                            ->whereIn('name', [
                                                'ver_citas', 'crear_citas', 'editar_citas', 'eliminar_citas',
                                                'ver_consultas', 'crear_consultas', 'editar_consultas', 'cerrar_consultas',
                                                'ver_cirugias', 'crear_cirugias', 'editar_cirugias',
                                                'ver_hospitalizaciones', 'crear_hospitalizaciones', 'editar_hospitalizaciones',
                                                'ver_vacunaciones', 'crear_vacunaciones', 'editar_vacunaciones',
                                                'ver_recetas',
                                            ])
                                            ->pluck('name', 'id')
                                    )
                                    ->columns(1)
                                    ->label('Permisos Médicos'),
                            ])
                            ->columnSpan(1),

                        Section::make('💊 Inventario & Farmacia')
                            ->schema([
                                CheckboxList::make('permissions')
                                    ->relationship('permissions', 'name')
                                    ->options(
                                        Permission::query()
                                            ->whereIn('name', [
                                                'ver_productos', 'crear_productos', 'editar_productos', 'eliminar_productos',
                                                'ver_categorias', 'crear_categorias', 'editar_categorias', 'eliminar_categorias',
                                            ])
                                            ->pluck('name', 'id')
                                    )
                                    ->columns(1)
                                    ->label('Permisos de Inventario'),
                            ])
                            ->columnSpan(1),

                        Section::make('💳 Facturación & Cobros')
                            ->schema([
                                CheckboxList::make('permissions')
                                    ->relationship('permissions', 'name')
                                    ->options(
                                        Permission::query()
                                            ->whereIn('name', [
                                                'ver_facturas', 'crear_facturas', 'editar_facturas', 'anular_facturas', 'imprimir_facturas',
                                            ])
                                            ->pluck('name', 'id')
                                    )
                                    ->columns(1)
                                    ->label('Permisos Financieros'),
                            ])
                            ->columnSpan(1),

                        Section::make('👥 Personal & Administración')
                            ->schema([
                                CheckboxList::make('permissions')
                                    ->relationship('permissions', 'name')
                                    ->options(
                                        Permission::query()
                                            ->whereIn('name', [
                                                'ver_empleados', 'crear_empleados', 'editar_empleados', 'eliminar_empleados',
                                                'ver_puestos', 'crear_puestos', 'editar_puestos',
                                            ])
                                            ->pluck('name', 'id')
                                    )
                                    ->columns(1)
                                    ->label('Permisos de Personal'),
                            ])
                            ->columnSpan(1),

                        Section::make('🛡️ Seguridad & Auditoría')
                            ->schema([
                                CheckboxList::make('permissions')
                                    ->relationship('permissions', 'name')
                                    ->options(
                                        Permission::query()
                                            ->whereIn('name', [
                                                'ver_usuarios', 'crear_usuarios', 'editar_usuarios', 'eliminar_usuarios',
                                                'ver_roles', 'crear_roles', 'editar_roles', 'eliminar_roles',
                                                'ver_bitacora', 'ver_calendario',
                                            ])
                                            ->pluck('name', 'id')
                                    )
                                    ->columns(1)
                                    ->label('Permisos del Sistema'),
                            ])
                            ->columnSpan(1),
                    ]),
                ]),
        ]);
    }
}
