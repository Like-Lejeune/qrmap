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
        // Équipe QRMap (blog, contenus du site) — voir config/qrmap.php
        Gate::define('staff', function (User $user) {
            $emails = array_map('strtolower', config('qrmap.staff_emails', []));
            if ($emails) {
                return in_array(strtolower($user->email), $emails, true);
            }
            return $user->id === User::query()->min('id');
        });
    }
}
