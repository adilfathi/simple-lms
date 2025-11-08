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
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Gate untuk cek apakah user adalah Admin
        Gate::define('is-admin', function ($user) {
            return $user->isAdmin();
        });

        // Gate untuk cek apakah user adalah Peserta
        Gate::define('is-peserta', function ($user) {
            return $user->isPeserta();
        });

        // Gate untuk akses mengelola materi (hanya Admin)
        Gate::define('manage-materi', function ($user) {
            return $user->isAdmin();
        });
    }
}

