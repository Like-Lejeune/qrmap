<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Suppression automatique des données expirées (scans > 12 mois, demandes de contact > 3 ans).
// Nécessite la tâche cron Laravel : * * * * * php artisan schedule:run
Schedule::command('model:prune')->daily();

// Donner ou retirer le rôle de super administrateur :
//   php artisan qrmap:super-admin email@exemple.com
//   php artisan qrmap:super-admin email@exemple.com --retirer
Artisan::command('qrmap:super-admin {email} {--retirer : Retire le rôle}', function (string $email) {
    $user = \App\Models\User::whereRaw('LOWER(email) = ?', [strtolower($email)])->first();
    if (!$user) {
        $this->error("Aucun compte avec l'e-mail {$email}.");
        return 1;
    }
    $user->role = $this->option('retirer') ? \App\Models\User::ROLE_USER : \App\Models\User::ROLE_SUPER_ADMIN;
    $user->save();
    $this->info($user->email . ' : ' . ($user->isSuperAdmin() ? 'super administrateur' : 'utilisateur'));
    $this->line('Super administrateurs : ' . \App\Models\User::where('role', \App\Models\User::ROLE_SUPER_ADMIN)->pluck('email')->implode(', '));
    return 0;
})->purpose('Donner ou retirer le rôle de super administrateur QRMap');
