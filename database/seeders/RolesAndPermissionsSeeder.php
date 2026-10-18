<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // =====================================================================
        // LISTA DE PERMISOS AGRUPADOS POR MÓDULOS
        // =====================================================================
        $modulosPermisos = [
            'Pacientes & Clientes' => [
                'ver_clientes'       => 'Ver listado y fichas de clientes',
                'crear_clientes'     => 'Registrar nuevos clientes',
                'editar_clientes'    => 'Editar información de clientes',
                'eliminar_clientes'  => 'Eliminar clientes',
                'ver_mascotas'       => 'Ver listado y fichas de mascotas',
                'crear_mascotas'     => 'Registrar nuevas mascotas',
                'editar_mascotas'    => 'Editar información de mascotas',
                'eliminar_mascotas'  => 'Eliminar mascotas',
                'imprimir_carnet'    => 'Imprimir carnet de vacunas / ficha clínica',
            ],
            'Área Médica' => [
                'ver_citas'                 => 'Ver agenda de citas',
                'crear_citas'               => 'Agendar nuevas citas',
                'editar_citas'              => 'Editar y reagendar citas',
                'eliminar_citas'            => 'Cancelar / eliminar citas',
                'ver_consultas'             => 'Ver historial de consultas médicas',
                'crear_consultas'           => 'Iniciar nueva consulta médica',
                'editar_consultas'          => 'Editar consultas y diagnósticos',
                'cerrar_consultas'          => 'Cerrar consulta médica',
                'ver_cirugias'              => 'Ver programación quirúrgica',
                'crear_cirugias'            => 'Programar cirugías',
                'editar_cirugias'           => 'Actualizar estado quirúrgico',
                'ver_hospitalizaciones'     => 'Ver pacientes hospitalizados',
                'crear_hospitalizaciones'   => 'Ingresar paciente a hospitalización',
                'editar_hospitalizaciones'  => 'Actualizar evolución y dar de alta',
                'ver_vacunaciones'          => 'Ver registro de vacunaciones',
                'crear_vacunaciones'        => 'Registrar aplicación de vacunas',
                'editar_vacunaciones'       => 'Reagendar y confirmar vacunas',
                'ver_recetas'               => 'Ver y prescribir recetas médicas',
            ],
            'Inventario & Farmacia' => [
                'ver_productos'       => 'Ver inventario de productos y farmacia',
                'crear_productos'     => 'Registrar nuevos medicamentos/productos',
                'editar_productos'    => 'Actualizar stock, precios y lotes',
                'eliminar_productos'  => 'Eliminar productos del inventario',
                'ver_categorias'      => 'Ver categorías de productos',
                'crear_categorias'    => 'Crear nuevas categorías',
                'editar_categorias'   => 'Editar categorías',
                'eliminar_categorias' => 'Eliminar categorías',
                'ver_proveedores'      => 'Ver listado de proveedores',
                'crear_proveedores'    => 'Registrar nuevos proveedores',
                'editar_proveedores'   => 'Editar información de proveedores',
                'eliminar_proveedores' => 'Eliminar proveedores',
                'ver_compras'          => 'Ver registro de compras y órdenes',
                'crear_compras'        => 'Registrar nuevas compras de inventario',
                'editar_compras'       => 'Editar órdenes de compra',
                'anular_compras'       => 'Anular compras registradas',
                'ver_kardex'           => 'Consultar Kardex y movimientos de inventario',
                'crear_ajustes_inventario' => 'Registrar ajustes manuales de stock y mermas',
            ],
            'Facturación & Cobros' => [
                'ver_facturas'          => 'Ver historial de facturación',
                'crear_facturas'        => 'Emitir nuevas facturas y cobros',
                'editar_facturas'       => 'Editar detalles de facturas',
                'anular_facturas'       => 'Anular o cancelar facturas',
                'imprimir_facturas'     => 'Descargar e imprimir facturas PDF',
                'ver_pagos'             => 'Ver registro y recibos de pagos',
                'crear_pagos'           => 'Registrar cobros y pagos de facturas',
                'anular_pagos'          => 'Anular recibos de pago',
            ],
            'Personal & Administración' => [
                'ver_empleados'      => 'Ver lista del personal y veterinarios',
                'crear_empleados'    => 'Registrar nuevo personal',
                'editar_empleados'   => 'Editar datos del personal',
                'eliminar_empleados' => 'Desactivar / eliminar personal',
                'ver_puestos'        => 'Ver puestos de trabajo',
                'crear_puestos'      => 'Crear puestos de trabajo',
                'editar_puestos'     => 'Editar puestos de trabajo',
            ],
            'Seguridad & Sistema' => [
                'ver_usuarios'      => 'Ver usuarios del sistema',
                'crear_usuarios'    => 'Crear nuevos usuarios de acceso',
                'editar_usuarios'   => 'Editar usuarios y credenciales',
                'eliminar_usuarios' => 'Eliminar usuarios',
                'ver_roles'         => 'Ver roles y permisos',
                'crear_roles'       => 'Crear y configurar roles',
                'editar_roles'      => 'Modificar permisos asignados a roles',
                'eliminar_roles'    => 'Eliminar roles',
                'ver_bitacora'      => 'Ver auditoría y bitácora de actividades',
            ],
        ];

        // Crear todos los permisos en la base de datos
        foreach ($modulosPermisos as $modulo => $permisos) {
            foreach ($permisos as $name => $descripcion) {
                Permission::firstOrCreate(
                    ['name' => $name, 'guard_name' => 'web']
                );
            }
        }

        // =====================================================================
        // 1. ROL: ADMINISTRADOR (Acceso Total)
        // =====================================================================
        $adminRole = Role::firstOrCreate(['name' => 'Administrador', 'guard_name' => 'web']);
        $adminRole->syncPermissions(Permission::all());

        // =====================================================================
        // 2. ROL: VETERINARIO (Clínica, Pacientes, Prescripción, Consulta de Stock)
        // =====================================================================
        $veterinarioRole = Role::firstOrCreate(['name' => 'Veterinario', 'guard_name' => 'web']);
        $veterinarioPermisos = [
            'ver_clientes', 'crear_clientes', 'editar_clientes',
            'ver_mascotas', 'crear_mascotas', 'editar_mascotas', 'imprimir_carnet',
            'ver_citas', 'crear_citas', 'editar_citas',
            'ver_consultas', 'crear_consultas', 'editar_consultas', 'cerrar_consultas',
            'ver_cirugias', 'crear_cirugias', 'editar_cirugias',
            'ver_hospitalizaciones', 'crear_hospitalizaciones', 'editar_hospitalizaciones',
            'ver_vacunaciones', 'crear_vacunaciones', 'editar_vacunaciones',
            'ver_recetas',
            'ver_productos', 'ver_categorias',
            'ver_facturas', 'crear_facturas', 'imprimir_facturas',
        ];
        $veterinarioRole->syncPermissions($veterinarioPermisos);

        // =====================================================================
        // 3. ROL: RECEPCIONISTA / ASISTENTE (Citas, Clientes, Pacientes, Cobros)
        // =====================================================================
        $recepcionistaRole = Role::firstOrCreate(['name' => 'Recepcionista', 'guard_name' => 'web']);
        $recepcionistaPermisos = [
            'ver_clientes', 'crear_clientes', 'editar_clientes',
            'ver_mascotas', 'crear_mascotas', 'editar_mascotas', 'imprimir_carnet',
            'ver_citas', 'crear_citas', 'editar_citas',
            'ver_vacunaciones', 'editar_vacunaciones',
            'ver_facturas', 'crear_facturas', 'imprimir_facturas',
            'ver_productos',
        ];
        $recepcionistaRole->syncPermissions($recepcionistaPermisos);

        // =====================================================================
        // 4. ROL: FARMACÉUTICO / CAJERO (Inventario, Facturación, Cobros)
        // =====================================================================
        $cajeroRole = Role::firstOrCreate(['name' => 'Farmacéutico / Cajero', 'guard_name' => 'web']);
        $cajeroPermisos = [
            'ver_clientes',
            'ver_mascotas',
            'ver_productos', 'crear_productos', 'editar_productos',
            'ver_categorias', 'crear_categorias', 'editar_categorias',
            'ver_proveedores', 'crear_proveedores', 'editar_proveedores',
            'ver_compras', 'crear_compras', 'editar_compras',
            'ver_kardex', 'crear_ajustes_inventario',
            'ver_facturas', 'crear_facturas', 'editar_facturas', 'anular_facturas', 'imprimir_facturas',
            'ver_pagos', 'crear_pagos',
            'ver_recetas',
        ];
        $cajeroRole->syncPermissions($cajeroPermisos);

        // =====================================================================
        // ASIGNAR ROL ADMINISTRADOR A USUARIOS EXISTENTES
        // =====================================================================
        $users = User::all();
        foreach ($users as $user) {
            if ($user->roles()->count() === 0) {
                $user->assignRole('Administrador');
            }
        }

        $this->command->info('✅ Permisos, Roles y asignaciones creados correctamente.');
    }
}
