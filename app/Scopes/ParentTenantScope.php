<?php
// app/Scopes/ParentTenantScope.php

namespace App\Scopes;

use App\Support\Tenancy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Isolation par compte des modèles sans user_id : ils appartiennent au compte
 * propriétaire de leur parent (étage → bâtiment → site → user_id).
 * Le parent porte lui-même un scope de compte, donc la remontée est automatique.
 */
class ParentTenantScope implements Scope
{
    public function __construct(private string $parent, private string $foreignKey) {}

    public function apply(Builder $builder, Model $model): void
    {
        if (Tenancy::filters()) {
            $builder->whereIn($model->getTable() . '.' . $this->foreignKey, $this->parent::query()->select('id'));
        }
    }
}
