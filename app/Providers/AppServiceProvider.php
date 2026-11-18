<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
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
        // JANGAN paksa root URL ke APP_URL. Kalau dipaksa ke alamat devtunnel, form login,
        // redirect, dan asset selalu mengarah ke tunnel walau kamu buka lewat localhost
        // (hasilnya 404 saat port belum di-forward, atau 419 karena cookie sesi beda host).
        // Host dan skema dibaca dari request, dan header X-Forwarded-* dari devtunnel
        // sudah dipercaya lewat trustProxies di bootstrap/app.php.

        Gate::before(function ($user, $ability) {
            return $user->hasRole('admin') ? true : null; // sesuaikan 'admin' / 'Admin'
        });
    }
}