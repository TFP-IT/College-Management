<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // School admins (role 1 = super admin, 2 = admin) run the public website content (notices,
        // gallery, staff, pages). This does not need Spatie roles, which this branch's User model
        // does not use. Every other ability falls through to the normal checks.
        Gate::before(function ($user, string $ability) {
            if ($ability === 'cms.manage'
                && in_array((int) $user->role_id, [1, 2], true)
                && $user->account_status !== 'disable') {
                return true;
            }

            return null;
        });
    }
}
