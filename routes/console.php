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

// Vérifier l'envoi des e-mails :            php artisan qrmap:test-mail vous@exemple.com
Artisan::command('qrmap:test-mail {email}', function (string $email) {
    $user = new \App\Models\User(['name' => 'Test QRMap', 'email' => $email, 'locale' => 'fr']);
    $this->line('Envoi via ' . config('mail.default') . ' (' . config('mail.mailers.smtp.host') . ':' . config('mail.mailers.smtp.port') . '), expéditeur ' . config('qrmap.noreply'));
    if (in_array(config('mail.default'), ['log', 'array'], true)) {
        $this->error('MAIL_MAILER=' . config('mail.default') . ' : aucun e-mail ne part réellement. Mettez MAIL_MAILER=smtp dans .env.');
        return 1;
    }
    try {
        \Illuminate\Support\Facades\Mail::to($email)->locale('fr')->send(new \App\Mail\WelcomeActivationMail($user, '123456'));
    } catch (\Throwable $e) {
        $this->error('Échec : ' . $e->getMessage());
        return 1;
    }
    $this->info("E-mail de test envoyé à {$email} (le code 123456 est factice).");
    return 0;
})->purpose("Envoyer un e-mail de bienvenue de test");

// Confirmer un compte à la main (client qui ne reçoit pas son code) : php artisan qrmap:activer client@exemple.com
Artisan::command('qrmap:activer {email}', function (string $email) {
    $user = \App\Models\User::whereRaw('LOWER(email) = ?', [strtolower($email)])->first();
    if (!$user) {
        $this->error("Aucun compte avec l'e-mail {$email}.");
        return 1;
    }
    app(\App\Services\AccountActivation::class)->markVerified($user);
    $this->info("{$user->email} : compte activé.");
    return 0;
})->purpose("Activer un compte sans code");

// Donner ou retirer l'accès aux demandes reçues (sans le blog) :
//   php artisan qrmap:commercial parfait@exemple.com
//   php artisan qrmap:commercial parfait@exemple.com --retirer
Artisan::command('qrmap:commercial {email} {--retirer : Retire l\'accès}', function (string $email) {
    $user = \App\Models\User::whereRaw('LOWER(email) = ?', [strtolower($email)])->first();
    if (!$user) {
        $this->error("Aucun compte avec l'e-mail {$email}. La personne doit d'abord créer son compte.");
        return 1;
    }
    if ($user->isSuperAdmin()) {
        $this->info("{$user->email} est super administrateur : il voit déjà les demandes. Rien n'a changé.");
        return 0;
    }
    $user->role = $this->option('retirer') ? \App\Models\User::ROLE_USER : \App\Models\User::ROLE_SALES;
    $user->save();
    $this->info("{$user->email} : " . ($user->canSeeLeads() ? 'voit les demandes reçues.' : 'ne voit plus les demandes reçues.'));
    return 0;
})->purpose('Donner ou retirer l\'accès aux demandes reçues');
