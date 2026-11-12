<?php

namespace Tests\Feature;

use App\Filament\Resources\Roles\Pages\ListRoles;
use App\Filament\Resources\Roles\Support\RolePermissionHelper;
use App\Filament\Resources\Citas\CitaResource;
use App\Filament\Resources\Clientes\ClienteResource;
use App\Filament\Resources\Consultas\ConsultaResource;
use App\Filament\Resources\Facturas\FacturaResource;
use App\Filament\Resources\Mascotas\MascotaResource;
use App\Filament\Pages\Dashboard;
use App\Filament\Widgets\ConsultasChart;
use App\Filament\Widgets\FacturacionChart;
use Filament\Facades\Filament;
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

    public function test_users_only_access_resources_widgets_and_reports_they_are_permitted_to_view(): void
    {
        $role = Role::create(['name' => 'Solo Facturación', 'guard_name' => 'web']);
        $role->givePermissionTo('ver_facturas');

        $user = User::factory()->create();
        $user->assignRole($role);
        $this->actingAs($user);

        $this->assertTrue(FacturaResource::canViewAny());
        $this->assertFalse(FacturaResource::canCreate());
        $this->assertFalse(ClienteResource::canViewAny());
        $this->assertTrue(FacturacionChart::canView());
        $this->assertFalse(ConsultasChart::canView());

        $this->get(route('filament.admin.resources.clientes.index'))->assertForbidden();
        $this->get(route('reportes.citas.pdf'))->assertForbidden();
    }

    public function test_seeding_never_promotes_users_without_a_role_to_administrator(): void
    {
        $user = User::factory()->create();

        $this->seed(RolesAndPermissionsSeeder::class);

        $this->assertFalse($user->fresh()->hasRole('Administrador'));
        $this->assertTrue($user->fresh()->getAllPermissions()->isEmpty());

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_guest_pdf_requests_redirect_to_the_filament_login(): void
    {
        $this->get(route('reportes.citas.pdf'))
            ->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_dashboard_greets_the_authenticated_user_by_name(): void
    {
        $this->actingAs($this->admin);

        $dashboard = app(Dashboard::class);

        $this->assertSame('Panel de control', $dashboard->getTitle());
        $this->assertSame(
            "Hola, {$this->admin->name} 👋. Bienvenido al panel de control",
            $dashboard->getHeading()
        );
    }

    public function test_topbar_replaces_global_search_with_permission_aware_quick_links(): void
    {
        $role = Role::create(['name' => 'Acceso de agenda', 'guard_name' => 'web']);
        $role->givePermissionTo(['ver_citas', 'ver_consultas', 'ver_mascotas', 'crear_facturas']);

        $user = User::factory()->create();
        $user->assignRole($role);
        $this->actingAs($user);

        $this->assertNull(Filament::getPanel('admin')->getGlobalSearchProvider());
        $this->assertTrue(Filament::getPanel('admin')->hasDatabaseNotifications());
        $this->assertSame(asset('favicon.svg'), Filament::getPanel('admin')->getFavicon());

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Atajos')
            ->assertSee('Agenda de citas')
            ->assertSee('href="' . e(CitaResource::getUrl('index')) . '"', false)
            ->assertSee('href="' . e(ConsultaResource::getUrl('index')) . '"', false)
            ->assertSee('href="' . e(MascotaResource::getUrl('index')) . '"', false)
            ->assertSee('href="' . e(FacturaResource::getUrl('create')) . '"', false)
            ->assertDontSee('Registrar cliente')
            ->assertDontSee('Inventario')
            ->assertDontSee('Registrar vacunación')
            ->assertDontSee('Registrar compra')
            ->assertDontSee('Buscar');
    }

    public function test_topbar_shortcuts_remain_hidden_without_matching_permissions(): void
    {
        $role = Role::create(['name' => 'Sin accesos rapidos', 'guard_name' => 'web']);
        $role->givePermissionTo('ver_roles');
        $user = User::factory()->create();
        $user->assignRole($role);
        $this->actingAs($user);

        $this->get('/admin')
            ->assertOk()
            ->assertDontSee('Atajos')
            ->assertDontSee('Agenda de citas')
            ->assertDontSee('Nueva factura');
    }
}
