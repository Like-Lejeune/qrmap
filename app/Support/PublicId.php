<?php
// app/Support/PublicId.php
//
// Identifiants chiffrés pour les adresses : /plan-editor/12/edit devient
// /plan-editor/<22 caractères illisibles>/edit.
//
// Un bloc AES-256 de 16 octets contient [empreinte du type | numéro] :
//   - le numéro n'est pas lisible et les adresses ne se suivent pas ;
//   - l'empreinte sert de contrôle : une adresse inventée, ou celle d'un bâtiment
//     utilisée pour un étage, ne se déchiffre pas (→ 404) ;
//   - rien à stocker en base, donc aucune migration.
//
// La clé dérive d'APP_KEY : si APP_KEY change, les adresses de l'espace gestionnaire
// changent aussi. Les QR codes imprimés (/scan/{uuid}) n'en dépendent pas.
//
// Ce chiffrement ne remplace pas le contrôle d'accès, assuré par les scopes de compte.

namespace App\Support;

final class PublicId
{
    private const CIPHER = 'aes-256-ecb';   // un seul bloc, unique par (type, numéro)

    public static function encode(string $type, int $id): string
    {
        $raw = openssl_encrypt(self::tag($type) . pack('J', $id), self::CIPHER, self::key(), OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING);

        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }

    /** Numéro d'origine, ou null si la valeur n'a pas été produite par encode() pour ce type. */
    public static function decode(string $type, mixed $value): ?int
    {
        if (! is_string($value) || ! preg_match('/^[A-Za-z0-9_-]{22}$/', $value)) {
            return null;
        }
        $raw = base64_decode(strtr($value, '-_', '+/'), true);
        if ($raw === false || strlen($raw) !== 16) {
            return null;
        }
        $plain = openssl_decrypt($raw, self::CIPHER, self::key(), OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING);
        if ($plain === false || ! hash_equals(self::tag($type), substr($plain, 0, 8))) {
            return null;
        }

        return unpack('J', substr($plain, 8))[1];
    }

    private static function tag(string $type): string
    {
        return substr(hash_hmac('sha256', 'type:' . $type, self::key(), true), 0, 8);
    }

    private static function key(): string
    {
        return hash_hmac('sha256', 'qrmap-public-id', (string) config('app.key'), true);
    }
}
