<?php

namespace App\Providers;

use App\Models\Permintaan;
use App\Models\User;
use App\Policies\PermintaanPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Permintaan::class, PermintaanPolicy::class);

        // Aksi putusan hanya untuk admin.
        Gate::define('putus-permintaan', function (User $user): bool {
            return $user->isAdmin();
        });
    }
}
