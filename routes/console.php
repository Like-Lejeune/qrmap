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
