<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Implicitly grant "Administrator" role all permissions
        // This works in the User model logic, but Gate::before is a good global catch-all
        \Illuminate\Support\Facades\Gate::before(function ($user, $ability) {
            return $user->hasRole('administrator') ? true : null;
        });

        // Define gates for each permission
        // Since we have many permissions, we can load them dynamically or just rely on the User model helper
        // But for @can directive to work with slugs, we need to define them.
        
        // We can fetch all permissions and define a Gate for each.
        // However, fetching on every request might be heavy if not cached.
        // A better approach is to use a callback that checks the user's permissions.
        
        // Actually, Laravel's Gate automatically checks if a policy exists. 
        // But for simple string abilities (like @can('edit_post')), we need to define them.
        
        // Let's iterate all permissions if the table exists (to avoid errors during migration)
        if (\Illuminate\Support\Facades\Schema::hasTable('permissions')) {
            try {
                // To avoid N+1 or heavy query on every boot, we might cache this or just define a general rule.
                // But Laravel Gate doesn't support a "catch-all" for any string ability easily without defining it.
                // UNLESS we use `Gate::define` inside a loop.
                
                // Optimized way: 
                // Don't loop database. Just define a callback that checks if the ability matches a permission.
                // But Gate doesn't work like that by default for arbitrary strings.
                
                // So, let's just use the `User::hasPermission` method in our views, 
                // OR we define a simple Gate for each known permission.
                
                // Let's load all permissions (it's a small table usually)
                $permissions = \App\Models\Permission::all();
                foreach ($permissions as $permission) {
                    \Illuminate\Support\Facades\Gate::define($permission->slug, function ($user) use ($permission) {
                        return $user->hasPermission($permission->slug);
                    });
                }
            } catch (\Exception $e) {
                // Migrations might not be run yet
            }
        }
    }
}
