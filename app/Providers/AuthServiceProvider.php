<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->registerPolicies();

        // Gate untuk operator
        Gate::define('access-kategori', function ($user) {
            return in_array($user->role, ['operator', 'super_admin']);
        });

        Gate::define('access-riwayat-transaksi', function ($user) {
            return in_array($user->role, ['operator', 'super_admin']);
        });

        // Gate untuk admin
        Gate::define('access-kelola-barang', function ($user) {
            return in_array($user->role, ['admin', 'super_admin']);
        });

        // Gate untuk super admin
        Gate::define('access-kelola-user', function ($user) {
            return $user->role === 'super_admin';
        });
    }
}