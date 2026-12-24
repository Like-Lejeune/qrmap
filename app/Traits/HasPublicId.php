<?php
// app/Traits/HasPublicId.php

namespace App\Traits;

use App\Support\PublicId;

/**
 * Le modèle apparaît dans les adresses et les formulaires sous un identifiant chiffré.
 * route('plan-editor.edit', $site) l'utilise tout seul : passer le modèle, jamais $site->id.
 */
trait HasPublicId
{
    public function getPublicIdAttribute(): ?string
    {
        return $this->getKey() ? PublicId::encode($this->getTable(), (int) $this->getKey()) : null;
    }

    public function getRouteKey()
    {
        return $this->public_id;
    }

    /** Liaison de route (y compris imbriquée) : un numéro en clair n'est plus accepté. */
    public function resolveRouteBindingQuery($query, $value, $field = null)
    {
        if ($field !== null && $field !== $this->getRouteKeyName()) {
            return parent::resolveRouteBindingQuery($query, $value, $field);
        }

        return $query->where($this->getQualifiedKeyName(), PublicId::decode($this->getTable(), $value) ?? 0);
    }

    /** Retrouve un enregistrement du compte connecté à partir de son identifiant chiffré. */
    public static function findByPublicId(mixed $value): ?static
    {
        $id = PublicId::decode((new static)->getTable(), $value);

        return $id ? static::query()->find($id) : null;
    }
}
