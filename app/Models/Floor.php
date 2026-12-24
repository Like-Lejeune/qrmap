<?php

namespace App\Models;

use App\Scopes\ParentTenantScope;
use App\Traits\HasPublicId;
use Illuminate\Database\Eloquent\Model;

// Floor.php
class Floor extends Model {
    use HasPublicId;

    protected $fillable = ['building_id', 'level', 'label', 'label_en', 'plan_2d', 'rooms', 'outline'];
    protected $casts = ['plan_2d' => 'array', 'rooms' => 'array', 'outline' => 'array'];

    protected static function booted(): void
    {
        static::addGlobalScope(new ParentTenantScope(Building::class, 'building_id'));
    }

    public function building() { return $this->belongsTo(Building::class); }
    public function qrCodes() { return $this->hasMany(QrCode::class); }
    public function destinations() {return $this->hasMany(Destination::class);
}
}