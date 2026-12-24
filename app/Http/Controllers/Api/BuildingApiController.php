<?php

// =============================================
// app/Http/Controllers/Api/BuildingApiController.php
// =============================================
namespace App\Http\Controllers\Api;
 
use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Site;
 
class BuildingApiController extends Controller
{
    public function bySite(Site $site)
    {
        return response()->json($site->buildings()->get()
            ->map(fn ($b) => ['id' => $b->public_id, 'name' => $b->name, 'floors_count' => $b->floors_count]));
    }
 
    public function floors(Building $building)
    {
        return response()->json($building->floors()->orderBy('level')->get()
            ->map(fn ($f) => ['id' => $f->public_id, 'level' => $f->level, 'label' => $f->label]));
    }
}