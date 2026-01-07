<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Objects\Polygon;
use MatanYadaev\EloquentSpatial\Builders\SpatialBuilder;
use MatanYadaev\EloquentSpatial\Traits\HasSpatial;

class Zone extends Model
{
    use HasFactory, HasSpatial;

    protected $guarded = [];

    protected $casts = [
        'coordinates' => Polygon::class,
    ];

    public function instructors()
    {
        return $this->hasMany(Instructor::class, 'zone_id');
    }


}
