<?php
// app/Support/Tenancy.php

namespace App\Support;

use App\Models\User;

class Tenancy
{
    public static function mode(): string
    {
        return config('tenancy.mode', 'multi') === 'single' ? 'single' : 'multi';
    }

    public static function isSingle(): bool { return self::mode() === 'single'; }
    public static function isMulti(): bool  { return self::mode() === 'multi'; }

    private static bool $suspended = false;

    /** Faut-il limiter les données au compte connecté ? (mode multi, utilisateur connecté) */
    public static function filters(): bool
    {
        return ! self::$suspended && self::isMulti() && auth()->check();
    }

    /** Exécute $callback sans filtre de compte (pages publiques de scan). */
    public static function withoutFilter(callable $callback): mixed
    {
        $before = self::$suspended;
        self::$suspended = true;
        try {
            return $callback();
        } finally {
            self::$suspended = $before;
        }
    }

    /** Propriétaire de l'instance en mode single (config, sinon 1er user). */
    public static function ownerId(): ?int
    {
        if (! self::isSingle()) {
            return auth()->id();
        }

        $configured = config('tenancy.owner_id');
        if ($configured) {
            return (int) $configured;
        }

        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        return $cached = User::query()->orderBy('id')->value('id');
    }

    /** user_id à assigner à une ressource créée maintenant. */
    public static function resourceOwnerId(): ?int
    {
        return self::isSingle() ? self::ownerId() : auth()->id();
    }

    public static function organization(): ?string
    {
        return self::isSingle() ? config('tenancy.organization') : null;
    }
}