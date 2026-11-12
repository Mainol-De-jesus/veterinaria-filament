<?php

namespace App\Providers;

use App\Filament\Resources\Resource;
use App\Models\User;
use App\Observers\RoleActivityObserver;
use App\Policies\RolePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Role::class, RolePolicy::class);
        Role::observe(RoleActivityObserver::class);

        Gate::before(function (User $user, string $ability, array $arguments): ?bool {
            if ($user->hasRole('Administrador')) {
                return true;
            }

            if (! in_array($ability, ['view', 'viewAny', 'create', 'update', 'delete', 'deleteAny', 'forceDelete', 'forceDeleteAny'], true)) {
                return null;
            }

            $subject = $arguments[0] ?? null;
            $model = $subject instanceof Model ? $subject::class : (is_string($subject) && class_exists($subject) ? $subject : null);

            if (! $model) {
                return null;
            }

            $permissionAction = match ($ability) {
                'forceDelete', 'forceDeleteAny' => 'delete',
                default => $ability,
            };
            $permission = Resource::getPermissionForModelAction($model, $permissionAction);

            if ($permission === null) {
                return null;
            }

            return ($permission !== '') && $user->can($permission);
        });
    }
}
