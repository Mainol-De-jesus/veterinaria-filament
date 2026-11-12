<?php

namespace Tests\Feature;

use App\Filament\Resources\ActivityLogResource\Pages\ListActivityLogs;
use App\Models\ActivityLog;
use App\Models\Categoria;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_model_activity_is_recorded_and_visible_in_the_log_table(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Administrador');
        $this->actingAs($user);

        Categoria::create(['nombre' => 'Categoría de prueba']);

        $log = ActivityLog::query()
            ->where('model_type', Categoria::class)
            ->firstOrFail();

        Livewire::test(ListActivityLogs::class)
            ->assertCanSeeTableRecords([$log]);
    }

    public function test_sensitive_model_changes_are_not_saved_in_the_log(): void
    {
        $user = User::factory()->create();
        $user->update(['password' => 'new-test-password']);

        $log = ActivityLog::query()
            ->where('model_type', User::class)
            ->where('model_id', $user->getKey())
            ->where('action', 'updated')
            ->firstOrFail();

        $this->assertArrayNotHasKey('password', $log->changes);
    }

    public function test_role_changes_are_recorded_in_the_log(): void
    {
        $role = Role::create([
            'name' => 'Rol de prueba',
            'guard_name' => 'web',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'model_type' => Role::class,
            'model_id' => $role->getKey(),
            'action' => 'created',
        ]);
    }
}
