<?php

namespace Tests\Feature;

use App\Filament\Resources\Roles\Pages\ListRoles;
use App\Filament\Resources\Roles\Support\RolePermissionHelper;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleResourceTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('Administrador');
    }

    public function test_modules_config_matches_database_permissions(): void
    {
        $modules = RolePermissionHelper::getModulesConfig();
        $this->assertCount(6, $modules);

        $totalPermissionsInConfig = 0;
        foreach ($modules as $key => $config) {
            $options = RolePermissionHelper::getOptionsForModule($key);
            $descriptions = RolePermissionHelper::getDescriptionsForModule($key);

            $this->assertNotEmpty($options, "Module {$key} should have options");
            $this->assertCount(count($config['permissions']), $options);
            $this->assertCount(count($config['permissions']), $descriptions);

            $totalPermissionsInConfig += count($options);
        }

        $this->assertEquals(Permission::count(), $totalPermissionsInConfig);
    }

    public function test_can_create_role_via_modal_with_permissions_across_modules(): void
    {
        $this->actingAs($this->admin);

        $pacientesPerms = Permission::whereIn('name', ['ver_clientes', 'crear_clientes'])->pluck('id')->toArray();
        $medicaPerms = Permission::whereIn('name', ['ver_citas', 'crear_citas'])->pluck('id')->toArray();

        Livewire::test(ListRoles::class)
            ->callAction('create', [
                'name'                   => 'Asistente de Prueba Modal',
                'permissions_pacientes'  => $pacientesPerms,
                'permissions_medica'     => $medicaPerms,
                'permissions_inventario' => [],
                'permissions_facturacion'=> [],
                'permissions_personal'   => [],
                'permissions_seguridad'  => [],
            ])
            ->assertHasNoActionErrors();

        $role = Role::where('name', 'Asistente de Prueba Modal')->first();
        $this->assertNotNull($role);
        $this->assertCount(4, $role->permissions);
        $this->assertTrue($role->hasPermissionTo('ver_clientes'));
        $this->assertTrue($role->hasPermissionTo('crear_clientes'));
        $this->assertTrue($role->hasPermissionTo('ver_citas'));
        $this->assertTrue($role->hasPermissionTo('crear_citas'));
    }

    public function test_can_edit_role_via_modal_and_update_permissions(): void
    {
        $this->actingAs($this->admin);

        $role = Role::create(['name' => 'Rol Modal Editable', 'guard_name' => 'web']);
        $role->givePermissionTo(['ver_clientes', 'ver_facturas']);

        $editMedicaPerms = Permission::whereIn('name', ['ver_consultas'])->pluck('id')->toArray();

        Livewire::test(ListRoles::class)
            ->callTableAction('edit', $role, [
                'name'                   => 'Rol Modal Renombrado',
                'permissions_pacientes'  => [], // Desmarcar clientes
                'permissions_medica'     => $editMedicaPerms, // Agregar consultas
            ])
            ->assertHasNoTableActionErrors();

        $role->refresh();
        $this->assertEquals('Rol Modal Renombrado', $role->name);
        $this->assertFalse($role->hasPermissionTo('ver_clientes'));
        $this->assertTrue($role->hasPermissionTo('ver_consultas'));
        $this->assertTrue($role->hasPermissionTo('ver_facturas'));
    }
}
