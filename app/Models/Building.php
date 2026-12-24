<?php

namespace App\Models;

use App\Scopes\ParentTenantScope;
use App\Traits\HasPublicId;
use Illuminate\Database\Eloquent\Model;

// Building.php
class Building extends Model {
    use HasPublicId;

    protected $fillable = ['site_id', 'name', 'floors_count', 'model_3d', 'floor_plan_2d'];
    protected $casts = ['model_3d' => 'array', 'floor_plan_2d' => 'array'];

    protected static function booted(): void
    {
        static::addGlobalScope(new ParentTenantScope(Site::class, 'site_id'));
    }

    public function site()   { return $this->belongsTo(Site::class); }
    public function floors() { return $this->hasMany(Floor::class); }
    public function qrCodes() { return $this->hasMany(QrCode::class); }
}
