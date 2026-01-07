<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Zone;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    public function allZones()
    {
        $zones = Zone::all()->map(function ($zone) {
            $polygon = $zone->coordinates;

            $coordinates = $polygon?->getGeometries()[0]?->getCoordinates() ?? [];

            $latSum = 0;
            $lngSum = 0;
            $total = count($coordinates);

            $area = array_map(function ($coord) use (&$latSum, &$lngSum) {
                $lngSum += $coord[0];
                $latSum += $coord[1];
                return ['lat' => $coord[1], 'lng' => $coord[0]];
            }, $coordinates);

            $center = $total > 0
                ? ['lat' => $latSum / $total, 'lng' => $lngSum / $total]
                : null;

            return [
                'id' => $zone->id,
                'name' => $zone->name,
                'location' => [
                    'point' => $center,
                    'area' => $area,
                ],
            ];
        });

        return response()->json([
            'status' => true,
            'zones' => $zones,
        ]);
    }


}
