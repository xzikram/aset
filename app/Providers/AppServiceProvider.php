<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
        // Implicitly grant "Super Admin" role all permissions
        // This works in the app by using Gate-related functions like auth()->user->can() and @can()
        \Illuminate\Support\Facades\Gate::before(function ($user, $ability) {
            return $user->isSuperAdmin() ? true : null;
        });

        // Enforce Password Quality
        \Illuminate\Validation\Rules\Password::defaults(function () {
            // Production: Min 8, Mixed Case, Numbers, Symbols, Uncompromised
            return \Illuminate\Validation\Rules\Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised();
        });

        // Dynamically register permissions as gates
        try {
            // Check if table exists first to avoid migration issues
            if (\Illuminate\Support\Facades\Schema::hasTable('permissions')) {
                \App\Models\Permission::get()->map(function ($permission) {
                    \Illuminate\Support\Facades\Gate::define($permission->slug, function ($user) use ($permission) {
                        return $user->hasPermission($permission->slug);
                    });
                });
            }
        } catch (\Exception $e) {
            // Should not happen, but safe to ignore during initial setups
        }
    }
}
