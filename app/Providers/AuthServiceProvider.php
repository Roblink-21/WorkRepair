<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
     protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    public function boot()
    {
        $this->registerPolicies();

        Gate::define('manage-directors', function (User $user)
        {
            return $user->role->name === 'admin' || $user->role->name === 'company';
        });


        Gate::define('manage-technical', function (User $user)
        {
            return $user->role->name === 'admin' || $user->role->name === 'technical' || $user->role->name === 'company';
        });


        Gate::define('manage-admin', function (User $user)
        {
            return $user->role->name === 'admin';
        });


    }
}
