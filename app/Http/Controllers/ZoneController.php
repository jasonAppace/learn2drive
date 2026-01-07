<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use MatanYadaev\EloquentSpatial\Objects\LineString;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Objects\Polygon;
use Illuminate\Support\Facades\Response;

class ZoneController extends Controller
{
    public function zoneList()
    {
        $zones = Zone::get();
        return view('admin.zones.list', compact('zones'));
    }

    public function zoneCreate()
    {
        return view('admin.zones.create');
    }

    public function zoneStore(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255|unique:zones,name',
            'coordinates' => 'required',
        ]);

        try {
            $value = $request->coordinates;
            $decodedCoords = json_decode($value, true);
            $polygon = [];

            // return $decodedCoords;
            if (is_array($decodedCoords)) {
                foreach ($decodedCoords as $coords) {
                    if (isset($coords['lat']) && isset($coords['lng'])) {
                        $polygon[] = new Point((float) $coords['lat'], (float) $coords['lng']);
                    }
                }

                if (!empty($polygon) && $polygon[0] !== end($polygon)) {
                    $polygon[] = $polygon[0];
                }

                $result = Zone::create([
                    'name' => $request->name,
                    'coordinates' => new Polygon([new LineString($polygon)]),
                ]);
            }

            if ($result) {
                $request->session()->flash('modal-success', 'Zone created successfully.');
            } else {
                $request->session()->flash('modal-danger', 'Invalid coordinates format.');
            }

        } catch (\Exception $ex) {
            $request->session()->flash('modal-danger', 'Exception: ' . $ex->getMessage());
        }
    }

    public function zoneEdit($zoneId)
    {
        $zone = Zone::selectRaw("*,ST_AsText(ST_Centroid(`coordinates`)) as center")->findOrFail($zoneId);
        $area = json_decode($zone->coordinates[0]->toJson(), true);
        return view('admin.zones.edit', compact('zone', 'area'));
    }

    public function zoneUpdate(Request $request)
    {

        $zone = Zone::findOrFail($request->zoneId);

        $request->validate([
            'name' => ['required', 'string', Rule::unique('zones')->ignore($zone->id)],
            'coordinates' => 'required',
        ]);

        try {
            $value = $request->coordinates;
            $decodedCoords = json_decode($value, true);
            $polygon = [];

            if (is_array($decodedCoords)) {
                foreach ($decodedCoords as $coords) {
                    if (isset($coords['lat']) && isset($coords['lng'])) {
                        $polygon[] = new Point((float) $coords['lat'], (float) $coords['lng']);
                    }
                }

                if (!empty($polygon) && $polygon[0] !== end($polygon)) {
                    $polygon[] = $polygon[0];
                }


                $zone->name = $request->name;
                $zone->coordinates = new Polygon([new LineString($polygon)]);

            }

            if ($zone->save()) {
                $request->session()->flash('modal-success', 'Zone updated successfully.');
            } else {
                $request->session()->flash('modal-danger', 'Invalid coordinates format.');
            }

        } catch (\Exception $ex) {
            $request->session()->flash('modal-danger', 'Exception: ' . $ex->getMessage());
        }
    }

    public function zoneDelete(Request $request, $zoneId)
    {
        try {
            $zone = Zone::findOrFail($zoneId);
            if ($zone->delete()) {
                $request->session()->flash('modal-success', 'Zone deleted successfully.');
            } else {
                $request->session()->flash('modal-danger', 'Zone deletion failed.');
            }
        } catch (\Exception $e) {
            $request->session()->flash('modal-danger', 'Exception: ' . $e->getMessage());
        }

        return redirect()->back();
    }

    public function zoneUpdateStatus(Request $request, $zoneId)
    {
        $zone = Zone::findOrFail($zoneId);
        $zone->status = $request->status ? 1 : 0;
        if ($zone->save()) {
            $request->session()->flash('modal-success', 'Zone Status Updated Successfully');
        } else {
            $request->session()->flash('modal-danger', 'Something Went Wrong');
        }
    }

    public function zoneShow($zoneId)
    {
        $zone = Zone::selectRaw("*,ST_AsText(ST_Centroid(`coordinates`)) as center")->findOrFail($zoneId);
        $area = json_decode($zone->coordinates[0]->toJson(), true);
        return view('admin.zones.view', compact('zone', 'area'));
    }

    public function getZoneData($id)
    {
        $zone = Zone::findOrFail($id);

        $polygon = $zone->coordinates;

        if (!$polygon || empty($polygon->getGeometries()[0])) {
            return response()->json([
                'center' => null,
                'coordinates' => [],
            ]);
        }

        $coordinates = $polygon->getGeometries()[0]->getCoordinates(); 

        // Calculate center manually (centroid of polygon)
        $latSum = 0;
        $lngSum = 0;
        $total = count($coordinates);

        foreach ($coordinates as $coord) {
            $lngSum += $coord[0];
            $latSum += $coord[1];
        }

        $centerLat = $total > 0 ? $latSum / $total : 0;
        $centerLng = $total > 0 ? $lngSum / $total : 0;
        $center = "POINT({$centerLng} {$centerLat})";

        return response()->json([
            'center' => $center,
            'coordinates' => $coordinates,
        ]);
    }


}
