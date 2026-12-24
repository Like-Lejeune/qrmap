<?php
// app/Support/SvgImage.php

namespace App\Support;

/**
 * Adresse « data: » pour afficher un SVG importé dans une balise <img>.
 * Un navigateur n'exécute jamais les scripts d'un SVG chargé comme image.
 */
final class SvgImage
{
    public static function src(string $svg): string
    {
        // Sans espace de noms, un SVG collé à la main ne s'affiche pas comme image
        if (! preg_match('/<svg\b[^>]*\sxmlns\s*=/i', $svg)) {
            $svg = preg_replace('/<svg\b/i', '<svg xmlns="http://www.w3.org/2000/svg"', $svg, 1);
        }

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
