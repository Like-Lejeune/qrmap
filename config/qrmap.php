<?php
// config/qrmap.php — réglages propres au site QRMap

return [
    // Fuseau horaire de l'équipe (dates de publication saisies dans l'administration)
    'timezone' => env('QRMAP_TIMEZONE', 'Africa/Douala'),

    // Dossier web public où enregistrer les images envoyées (blog).
    // Sur Hostinger, la racine web est public_html : QRMAP_PUBLIC_DIR=/home/<compte>/domains/qrmap.app/public_html
    'public_dir' => env('QRMAP_PUBLIC_DIR', public_path()),

    // E-mails automatiques : expéditeur, et adresse où arrivent les réponses des clients
    'noreply' => env('QRMAP_NOREPLY', 'noreply@qrmap.app'),
    'contact' => env('QRMAP_CONTACT', 'contact@qrmap.app'),

    // Référencement : adresse officielle du site, code de vérification Search Console, Google Analytics
    'site_url'            => env('QRMAP_SITE_URL', 'https://qrmap.app'),
    'google_verification' => env('QRMAP_GOOGLE_VERIFICATION'),
    'ga_id'               => env('QRMAP_GA_ID'),

    // Calcul d'itinéraire : 'v3' (contour, types de zones) ou 'v2' pour revenir à l'ancien
    'pathfinder' => env('QRMAP_PATHFINDER', 'v3'),
];
