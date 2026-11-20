<?php

namespace App\Providers;

use App\Policies\ResourcePolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Register the single server-side policy for every domain model.
        $models = glob(app_path('Models/*.php')) ?: [];
        foreach ($models as $file) {
            $class = 'App\\Models\\'.basename($file, '.php');
            if (class_exists($class)) {
                Gate::policy($class, ResourcePolicy::class);
            }
        }

        Gate::define('access.admin', fn ($user) => $user->hasRole([
            'Super Admin', 'Company Admin', 'Branch Manager', 'Reservations Agent',
            'Flight Agent', 'Hotel Agent', 'Finance Officer', 'Content Editor', 'Customer Support',
        ]));

        Gate::define('manage.secrets', fn ($user) => $user->hasPermissionTo('manage.secrets'));
        Gate::define('approve.refund', fn ($user) => $user->hasPermissionTo('approve.refunds'));

        Gate::policy(Role::class, ResourcePolicy::class);
        Gate::policy(Permission::class, ResourcePolicy::class);

        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)
            ->by($request->ip().'|'.mb_strtolower((string) $request->input('email'))));

        RateLimiter::for('otp', fn (Request $request) => Limit::perMinutes(10, 3)
            ->by($request->ip().'|'.(string) ($request->input('reference') ?: $request->input('destination'))));

        RateLimiter::for('requests', fn (Request $request) => Limit::perMinute(8)->by($request->ip()));
    }
}
