<?php

namespace App\Filament\Resources;

use App\Models\ActivityLog;
use App\Models\Categoria;
use App\Models\Cita;
use App\Models\Cirugia;
use App\Models\Cliente;
use App\Models\Compra;
use App\Models\Consulta;
use App\Models\Empleado;
use App\Models\Empresa;
use App\Models\Especie;
use App\Models\Factura;
use App\Models\Hospitalizacion;
use App\Models\Mascota;
use App\Models\MovimientoInventario;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Puesto;
use App\Models\Raza;
use App\Models\User;
use App\Models\Vacuna;
use App\Models\Vacunacion;
use Filament\Resources\Resource as FilamentResource;
use Illuminate\Database\Eloquent\Model;

abstract class Resource extends FilamentResource
{
    /**
     * Maps each resource model to the permission that grants each CRUD action.
     * Missing actions are denied rather than implicitly enabled.
     *
     * @return array<class-string<Model>, array<string, string|null>>
     */
    public static function getPermissionMap(): array
    {
        return [
            ActivityLog::class => ['view' => 'ver_bitacora'],
            Categoria::class => [
                'view' => 'ver_categorias',
                'create' => 'crear_categorias',
                'update' => 'editar_categorias',
                'delete' => 'eliminar_categorias',
            ],
            Cita::class => [
                'view' => 'ver_citas',
                'create' => 'crear_citas',
                'update' => 'editar_citas',
                'delete' => 'eliminar_citas',
            ],
            Cirugia::class => [
                'view' => 'ver_cirugias',
                'create' => 'crear_cirugias',
                'update' => 'editar_cirugias',
            ],
            Cliente::class => [
                'view' => 'ver_clientes',
                'create' => 'crear_clientes',
                'update' => 'editar_clientes',
                'delete' => 'eliminar_clientes',
            ],
            Compra::class => [
                'view' => 'ver_compras',
                'create' => 'crear_compras',
                'update' => 'editar_compras',
            ],
            Consulta::class => [
                'view' => 'ver_consultas',
                'create' => 'crear_consultas',
                'update' => 'editar_consultas',
                'delete' => 'eliminar_consultas',
            ],
            Empleado::class => [
                'view' => 'ver_empleados',
                'create' => 'crear_empleados',
                'update' => 'editar_empleados',
                'delete' => 'eliminar_empleados',
            ],
            Empresa::class => [
                'view' => 'ver_configuracion_empresa',
                'create' => 'gestionar_configuracion_empresa',
                'update' => 'gestionar_configuracion_empresa',
            ],
            Especie::class => [
                'view' => 'ver_mascotas',
                'create' => 'crear_mascotas',
                'update' => 'editar_mascotas',
            ],
            Factura::class => [
                'view' => 'ver_facturas',
                'create' => 'crear_facturas',
                'update' => 'editar_facturas',
                'delete' => 'anular_facturas',
            ],
            Hospitalizacion::class => [
                'view' => 'ver_hospitalizaciones',
                'create' => 'crear_hospitalizaciones',
                'update' => 'editar_hospitalizaciones',
            ],
            Mascota::class => [
                'view' => 'ver_mascotas',
                'create' => 'crear_mascotas',
                'update' => 'editar_mascotas',
                'delete' => 'eliminar_mascotas',
            ],
            MovimientoInventario::class => [
                'view' => 'ver_kardex',
                'create' => 'crear_ajustes_inventario',
            ],
            Producto::class => [
                'view' => 'ver_productos',
                'create' => 'crear_productos',
                'update' => 'editar_productos',
                'delete' => 'eliminar_productos',
            ],
            Proveedor::class => [
                'view' => 'ver_proveedores',
                'create' => 'crear_proveedores',
                'update' => 'editar_proveedores',
                'delete' => 'eliminar_proveedores',
            ],
            Puesto::class => [
                'view' => 'ver_puestos',
                'create' => 'crear_puestos',
                'update' => 'editar_puestos',
            ],
            Raza::class => [
                'view' => 'ver_mascotas',
                'create' => 'crear_mascotas',
                'update' => 'editar_mascotas',
            ],
            User::class => [
                'view' => 'ver_usuarios',
                'create' => 'crear_usuarios',
                'update' => 'editar_usuarios',
                'delete' => 'eliminar_usuarios',
            ],
            Vacuna::class => [
                'view' => 'ver_vacunaciones',
                'create' => 'crear_vacunaciones',
                'update' => 'editar_vacunaciones',
            ],
            Vacunacion::class => [
                'view' => 'ver_vacunaciones',
                'create' => 'crear_vacunaciones',
                'update' => 'editar_vacunaciones',
            ],
        ];
    }

    public static function getPermissionForModelAction(string $model, string $action): ?string
    {
        $permissions = static::getPermissionMap()[$model] ?? null;

        if ($permissions === null) {
            return null;
        }

        return $permissions[$action] ?? '';
    }

    public static function canViewAny(): bool
    {
        return static::canPerformResourceAction('view');
    }

    public static function canCreate(): bool
    {
        return static::canPerformResourceAction('create');
    }

    public static function canEdit(Model $record): bool
    {
        return static::canPerformResourceAction('update', $record);
    }

    public static function canView(Model $record): bool
    {
        return static::canPerformResourceAction('view', $record);
    }

    public static function canDelete(Model $record): bool
    {
        return static::canPerformResourceAction('delete', $record);
    }

    public static function canDeleteAny(): bool
    {
        return static::canPerformResourceAction('delete');
    }

    protected static function canPerformResourceAction(string $action, ?Model $record = null): bool
    {
        $permission = static::getPermissionForModelAction(static::getModel(), $action);

        if ($permission === null) {
            return match ($action) {
                'view' => $record ? parent::canView($record) : parent::canViewAny(),
                'create' => parent::canCreate(),
                'update' => $record ? parent::canEdit($record) : false,
                'delete' => $record ? parent::canDelete($record) : parent::canDeleteAny(),
                default => false,
            };
        }

        return ($permission !== '') && (auth()->user()?->can($permission) ?? false);
    }
}
