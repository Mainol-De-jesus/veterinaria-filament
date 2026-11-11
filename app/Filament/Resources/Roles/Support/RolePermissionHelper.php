<?php

namespace App\Filament\Resources\Roles\Support;

use Spatie\Permission\Models\Permission;

class RolePermissionHelper
{
    /**
     * Retorna la configuración de todos los módulos con sus permisos,
     * etiquetas legibles y descripciones para la interfaz.
     */
    public static function getModulesConfig(): array
    {
        return [
            'pacientes' => [
                'label'       => 'Pacientes & Clientes',
                'tab_icon'    => 'heroicon-o-user-group',
                'description' => 'Gestión integral del padrón de propietarios, fichas de mascotas e historiales clínicos.',
                'field_name'  => 'permissions_pacientes',
                'permissions' => [
                    'ver_clientes' => [
                        'label'       => 'Ver Clientes',
                        'description' => 'Visualizar el listado y fichas de contacto de clientes.',
                    ],
                    'crear_clientes' => [
                        'label'       => 'Registrar Clientes',
                        'description' => 'Registrar nuevos clientes o propietarios en el sistema.',
                    ],
                    'editar_clientes' => [
                        'label'       => 'Editar Clientes',
                        'description' => 'Modificar datos de contacto y detalles de clientes.',
                    ],
                    'eliminar_clientes' => [
                        'label'       => 'Eliminar Clientes',
                        'description' => 'Dar de baja o remover registros de clientes.',
                    ],
                    'ver_mascotas' => [
                        'label'       => 'Ver Mascotas',
                        'description' => 'Consultar el padrón y perfiles clínicos de mascotas.',
                    ],
                    'crear_mascotas' => [
                        'label'       => 'Registrar Mascotas',
                        'description' => 'Crear fichas de nuevas mascotas asociadas a propietarios.',
                    ],
                    'editar_mascotas' => [
                        'label'       => 'Editar Mascotas',
                        'description' => 'Actualizar datos de identificación, especie y raza.',
                    ],
                    'eliminar_mascotas' => [
                        'label'       => 'Eliminar Mascotas',
                        'description' => 'Eliminar expedientes de mascotas del sistema.',
                    ],
                    'imprimir_carnet' => [
                        'label'       => 'Imprimir Carnet / Ficha',
                        'description' => 'Generar y descargar el carnet de vacunas y fichas en PDF.',
                    ],
                ],
            ],
            'medica' => [
                'label'       => 'Área Médica & Clínica',
                'tab_icon'    => 'heroicon-o-heart',
                'description' => 'Agenda de citas, consultas médicas, cirugías, hospitalizaciones y recetas.',
                'field_name'  => 'permissions_medica',
                'permissions' => [
                    'ver_citas' => [
                        'label'       => 'Ver Citas',
                        'description' => 'Consultar la agenda y calendario de citas médicas.',
                    ],
                    'crear_citas' => [
                        'label'       => 'Agendar Citas',
                        'description' => 'Programar nuevas citas para pacientes.',
                    ],
                    'editar_citas' => [
                        'label'       => 'Editar / Reagendar Citas',
                        'description' => 'Modificar horarios, motivos y estados de citas.',
                    ],
                    'eliminar_citas' => [
                        'label'       => 'Cancelar Citas',
                        'description' => 'Cancelar o eliminar citas programadas.',
                    ],
                    'ver_consultas' => [
                        'label'       => 'Ver Consultas',
                        'description' => 'Revisar historiales de consultas médicas realizadas.',
                    ],
                    'crear_consultas' => [
                        'label'       => 'Iniciar Consulta',
                        'description' => 'Atender pacientes y registrar diagnósticos y signos vitales.',
                    ],
                    'editar_consultas' => [
                        'label'       => 'Editar Consulta',
                        'description' => 'Modificar notas médicas y diagnósticos en curso.',
                    ],
                    'cerrar_consultas' => [
                        'label'       => 'Cerrar Consulta',
                        'description' => 'Concluir y finalizar formalmente una consulta médica.',
                    ],
                    'ver_cirugias' => [
                        'label'       => 'Ver Cirugías',
                        'description' => 'Consultar el quirófano y programación de cirugías.',
                    ],
                    'crear_cirugias' => [
                        'label'       => 'Programar Cirugías',
                        'description' => 'Registrar intervenciones quirúrgicas y equipos médicos.',
                    ],
                    'editar_cirugias' => [
                        'label'       => 'Actualizar Cirugías',
                        'description' => 'Modificar reportes post-operatorios y estados quirúrgicos.',
                    ],
                    'ver_hospitalizaciones' => [
                        'label'       => 'Ver Hospitalizaciones',
                        'description' => 'Monitorear el censo de pacientes internados en jaulas/boxes.',
                    ],
                    'crear_hospitalizaciones' => [
                        'label'       => 'Ingresar a Hospitalización',
                        'description' => 'Registrar el ingreso y motivo de hospitalización.',
                    ],
                    'editar_hospitalizaciones' => [
                        'label'       => 'Evolución y Alta',
                        'description' => 'Anotar evoluciones clínicas y dar de alta al paciente.',
                    ],
                    'ver_vacunaciones' => [
                        'label'       => 'Ver Vacunaciones',
                        'description' => 'Consultar el historial y calendario de vacunas.',
                    ],
                    'crear_vacunaciones' => [
                        'label'       => 'Registrar Vacunas',
                        'description' => 'Registrar la aplicación de dosis y lotes de vacunas.',
                    ],
                    'editar_vacunaciones' => [
                        'label'       => 'Modificar Vacunación',
                        'description' => 'Reagendar próximas dosis y confirmar aplicaciones.',
                    ],
                    'ver_recetas' => [
                        'label'       => 'Prescribir Recetas',
                        'description' => 'Emitir recetas médicas e indicaciones de medicamentos.',
                    ],
                ],
            ],
            'inventario' => [
                'label'       => 'Inventario & Farmacia',
                'tab_icon'    => 'heroicon-o-archive-box',
                'description' => 'Control de medicamentos, insumos clínicos, categorías y stock.',
                'field_name'  => 'permissions_inventario',
                'permissions' => [
                    'ver_productos' => [
                        'label'       => 'Ver Inventario',
                        'description' => 'Consultar productos, medicamentos, stock y precios.',
                    ],
                    'crear_productos' => [
                        'label'       => 'Registrar Productos',
                        'description' => 'Dar de alta nuevos artículos y medicamentos.',
                    ],
                    'editar_productos' => [
                        'label'       => 'Actualizar Stock y Precios',
                        'description' => 'Modificar existencias, costos y datos de productos.',
                    ],
                    'eliminar_productos' => [
                        'label'       => 'Eliminar Productos',
                        'description' => 'Dar de baja artículos del catálogo de inventario.',
                    ],
                    'ver_categorias' => [
                        'label'       => 'Ver Categorías',
                        'description' => 'Listar clasificaciones de inventario y medicamentos.',
                    ],
                    'crear_categorias' => [
                        'label'       => 'Crear Categorías',
                        'description' => 'Crear nuevas familias o categorías de productos.',
                    ],
                    'editar_categorias' => [
                        'label'       => 'Editar Categorías',
                        'description' => 'Modificar nombres y descripciones de categorías.',
                    ],
                    'eliminar_categorias' => [
                        'label'       => 'Eliminar Categorías',
                        'description' => 'Remover categorías no utilizadas.',
                    ],
                    'ver_proveedores' => [
                        'label'       => 'Ver Proveedores',
                        'description' => 'Consultar el directorio de proveedores y laboratorios.',
                    ],
                    'crear_proveedores' => [
                        'label'       => 'Registrar Proveedores',
                        'description' => 'Dar de alta nuevos suplidores o laboratorios.',
                    ],
                    'editar_proveedores' => [
                        'label'       => 'Editar Proveedores',
                        'description' => 'Modificar datos de contacto y comerciales de proveedores.',
                    ],
                    'eliminar_proveedores' => [
                        'label'       => 'Eliminar Proveedores',
                        'description' => 'Desactivar o eliminar proveedores del sistema.',
                    ],
                    'ver_compras' => [
                        'label'       => 'Ver Compras',
                        'description' => 'Consultar órdenes de compra e ingresos de mercancía.',
                    ],
                    'crear_compras' => [
                        'label'       => 'Registrar Compras',
                        'description' => 'Registrar recepciones de compras a proveedores.',
                    ],
                    'editar_compras' => [
                        'label'       => 'Editar Compras',
                        'description' => 'Modificar detalles y condiciones de órdenes de compra.',
                    ],
                    'anular_compras' => [
                        'label'       => 'Anular Compras',
                        'description' => 'Cancelar compras y revertir el stock ingresado.',
                    ],
                    'ver_kardex' => [
                        'label'       => 'Ver Kardex / Movimientos',
                        'description' => 'Auditar el historial de entradas, salidas y existencias.',
                    ],
                    'crear_ajustes_inventario' => [
                        'label'       => 'Ajustes de Inventario',
                        'description' => 'Registrar ajustes manuales por conteo físico o mermas.',
                    ],
                ],
            ],
            'facturacion' => [
                'label'       => 'Facturación & Finanzas',
                'tab_icon'    => 'heroicon-o-banknotes',
                'description' => 'Cobros de servicios, emisión de facturas y descargas en PDF.',
                'field_name'  => 'permissions_facturacion',
                'permissions' => [
                    'ver_facturas' => [
                        'label'       => 'Ver Facturación',
                        'description' => 'Consultar el registro histórico de facturas y cobros.',
                    ],
                    'crear_facturas' => [
                        'label'       => 'Emitir Facturas',
                        'description' => 'Generar nuevas facturas por servicios o medicamentos.',
                    ],
                    'editar_facturas' => [
                        'label'       => 'Editar Facturas',
                        'description' => 'Ajustar montos y conceptos de facturas pendientes.',
                    ],
                    'anular_facturas' => [
                        'label'       => 'Anular Facturas',
                        'description' => 'Cancelar o anular facturas emitidas por error.',
                    ],
                    'imprimir_facturas' => [
                        'label'       => 'Descargar / Imprimir PDF',
                        'description' => 'Imprimir y generar el comprobante fiscal en PDF.',
                    ],
                    'ver_pagos' => [
                        'label'       => 'Ver Pagos / Cobros',
                        'description' => 'Consultar el registro de pagos y recibos emitidos.',
                    ],
                    'crear_pagos' => [
                        'label'       => 'Registrar Pagos',
                        'description' => 'Cobrar facturas y asentar abonos por método de pago.',
                    ],
                    'anular_pagos' => [
                        'label'       => 'Anular Pagos',
                        'description' => 'Cancelar recibos de pago y restablecer saldo adeudado.',
                    ],
                ],
            ],
            'personal' => [
                'label'       => 'Personal & RRHH',
                'tab_icon'    => 'heroicon-o-identification',
                'description' => 'Directorio de veterinarios, asistentes, puestos de trabajo y equipo.',
                'field_name'  => 'permissions_personal',
                'permissions' => [
                    'ver_empleados' => [
                        'label'       => 'Ver Personal',
                        'description' => 'Consultar el directorio del personal de la clínica.',
                    ],
                    'crear_empleados' => [
                        'label'       => 'Registrar Personal',
                        'description' => 'Dar de alta nuevos empleados y veterinarios.',
                    ],
                    'editar_empleados' => [
                        'label'       => 'Editar Personal',
                        'description' => 'Modificar datos personales y laborales del personal.',
                    ],
                    'eliminar_empleados' => [
                        'label'       => 'Desactivar Personal',
                        'description' => 'Dar de baja o remover registros de empleados.',
                    ],
                    'ver_puestos' => [
                        'label'       => 'Ver Puestos',
                        'description' => 'Listar cargos y puestos de trabajo en la clínica.',
                    ],
                    'crear_puestos' => [
                        'label'       => 'Crear Puestos',
                        'description' => 'Crear nuevas funciones o puestos laborales.',
                    ],
                    'editar_puestos' => [
                        'label'       => 'Editar Puestos',
                        'description' => 'Modificar denominaciones y requisitos de puestos.',
                    ],
                ],
            ],
            'seguridad' => [
                'label'       => 'Seguridad & Sistema',
                'tab_icon'    => 'heroicon-o-shield-check',
                'description' => 'Cuentas de usuario, configuración de roles y auditoría.',
                'field_name'  => 'permissions_seguridad',
                'permissions' => [
                    'ver_usuarios' => [
                        'label'       => 'Ver Usuarios',
                        'description' => 'Visualizar cuentas de acceso al sistema.',
                    ],
                    'crear_usuarios' => [
                        'label'       => 'Crear Usuarios',
                        'description' => 'Registrar nuevos accesos y credenciales de usuario.',
                    ],
                    'editar_usuarios' => [
                        'label'       => 'Editar Usuarios',
                        'description' => 'Modificar datos, correos y contraseñas de usuarios.',
                    ],
                    'eliminar_usuarios' => [
                        'label'       => 'Eliminar Usuarios',
                        'description' => 'Dar de baja cuentas de usuario del sistema.',
                    ],
                    'ver_roles' => [
                        'label'       => 'Ver Roles & Permisos',
                        'description' => 'Consultar los roles de seguridad configurados.',
                    ],
                    'crear_roles' => [
                        'label'       => 'Crear Roles',
                        'description' => 'Definir nuevos perfiles de usuario y permisos.',
                    ],
                    'editar_roles' => [
                        'label'       => 'Editar Roles',
                        'description' => 'Ajustar la matriz de permisos de los roles existentes.',
                    ],
                    'eliminar_roles' => [
                        'label'       => 'Eliminar Roles',
                        'description' => 'Remover roles personalizados que no se utilicen.',
                    ],
                    'ver_bitacora' => [
                        'label'       => 'Bitácora de Auditoría',
                        'description' => 'Revisar el registro de actividades y eventos del sistema.',
                    ],
                    'ver_configuracion_empresa' => [
                        'label'       => 'Ver Configuración de Empresa',
                        'description' => 'Consultar los datos y la identidad de la clínica.',
                    ],
                    'gestionar_configuracion_empresa' => [
                        'label'       => 'Gestionar Configuración de Empresa',
                        'description' => 'Crear y actualizar los datos generales de la clínica.',
                    ],
                ],
            ],
        ];
    }

    /**
     * Retorna las opciones (id => label) para un módulo específico.
     */
    public static function getOptionsForModule(string $moduleKey): array
    {
        $config = static::getModulesConfig()[$moduleKey] ?? null;
        if (! $config) {
            return [];
        }

        $permissionNames = array_keys($config['permissions']);
        $dbPermissions = Permission::whereIn('name', $permissionNames)->get()->keyBy('name');

        $options = [];
        foreach ($config['permissions'] as $permName => $meta) {
            if ($dbPermissions->has($permName)) {
                $permission = $dbPermissions->get($permName);
                $options[$permission->id] = $meta['label'];
            }
        }

        return $options;
    }

    /**
     * Retorna las descripciones (id => description) para un módulo específico.
     */
    public static function getDescriptionsForModule(string $moduleKey): array
    {
        $config = static::getModulesConfig()[$moduleKey] ?? null;
        if (! $config) {
            return [];
        }

        $permissionNames = array_keys($config['permissions']);
        $dbPermissions = Permission::whereIn('name', $permissionNames)->get()->keyBy('name');

        $descriptions = [];
        foreach ($config['permissions'] as $permName => $meta) {
            if ($dbPermissions->has($permName)) {
                $permission = $dbPermissions->get($permName);
                $descriptions[$permission->id] = $meta['description'];
            }
        }

        return $descriptions;
    }

    /**
     * Retorna los IDs de permisos asignados a un rol para un módulo.
     */
    public static function getAssignedPermissionIdsForModule($role, string $moduleKey): array
    {
        if (! $role) {
            return [];
        }

        $config = static::getModulesConfig()[$moduleKey] ?? null;
        if (! $config) {
            return [];
        }

        $permissionNames = array_keys($config['permissions']);

        return $role->permissions()
            ->whereIn('name', $permissionNames)
            ->pluck('id')
            ->toArray();
    }

    /**
     * Recopila todos los IDs de permisos de los campos del formulario.
     */
    public static function extractAllPermissionIdsFromData(array $data): array
    {
        $fieldNames = collect(static::getModulesConfig())->pluck('field_name')->toArray();

        $selectedIds = [];
        foreach ($fieldNames as $fieldName) {
            if (isset($data[$fieldName]) && is_array($data[$fieldName])) {
                foreach ($data[$fieldName] as $id) {
                    if (! empty($id)) {
                        $selectedIds[] = (int) $id;
                    }
                }
            }
        }

        return array_values(array_unique($selectedIds));
    }
}
