<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\QrCodeService;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */

    public function register(): void
    {
       // $app->bind(\App\Services\QrCodeService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Super administrateur QRMap (blog, contenus du site) : colonne users.role
        Gate::define('super-admin', fn (User $user) => $user->isSuperAdmin());
        // Demandes reçues : super administrateurs et commerciaux
        Gate::define('leads', fn (User $user) => $user->canSeeLeads());
    }
}
