<?php
// config/qrmap.php — réglages propres au site QRMap

return [
    // Comptes de l'équipe QRMap autorisés à gérer le blog (e-mails séparés par des virgules).
    // Vide : seul le premier compte créé (id le plus petit) y a accès.
    'staff_emails' => array_values(array_filter(array_map('trim', explode(',', (string) env('QRMAP_STAFF_EMAILS', ''))))),

    // Fuseau horaire de l'équipe (dates de publication saisies dans l'administration)
    'timezone' => env('QRMAP_TIMEZONE', 'Africa/Douala'),

    // Dossier web public où enregistrer les images envoyées (blog).
    // Sur Hostinger, la racine web est public_html : QRMAP_PUBLIC_DIR=/home/<compte>/domains/qrmap.app/public_html
    'public_dir' => env('QRMAP_PUBLIC_DIR', public_path()),
];
