<?php

namespace App\Http\Controllers\Front\User;

use App\Http\Controllers\Controller;
use App\Models\Availability;
use App\Models\Booking;
use App\Models\Zone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use MatanYadaev\EloquentSpatial\Objects\Point;
use MatanYadaev\EloquentSpatial\Objects\Polygon;
use MatanYadaev\EloquentSpatial\Objects\LineString;

class AvailabilityController extends Controller
{
    public function check_availability(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'time' => 'required',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric'
        ]);

        try {
            $date = Carbon::parse($request->input('date'))->format('Y-m-d');
            $selectedTime = Carbon::parse($request->input('time'))->format('H:i:s');
            $lat = $request->input('lat');
            $lng = $request->input('lng');
            $point = "POINT($lng $lat)";

            // 1. First try exact containment
            $zone = DB::table('zones')
                ->where('status', 1)
                ->whereRaw("ST_Contains(coordinates, ST_GeomFromText(?))", [$point])
                ->first();

            // 2. If no containing zone, find nearest zone using simpler distance calculation
            if (!$zone) {
                // Get all active zones
                $allZones = DB::table('zones')
                    ->where('status', 1)
                    ->select('id', 'name', 'coordinates')
                    ->get();

                $nearestZone = null;
                $minDistance = PHP_FLOAT_MAX;

                foreach ($allZones as $z) {
                    // Get approximate distance (simplified calculation)
                    $distance = $this->calculateApproximateDistance($lat, $lng, $z->coordinates);

                    if ($distance < $minDistance) {
                        $minDistance = $distance;
                        $nearestZone = $z;
                    }
                }

                if ($nearestZone && $minDistance <= 50) { // Within 50km
                    $zone = $nearestZone;
                    $zone->distance = $minDistance * 1000; // Convert to meters for consistency
                }
            }

            if (!$zone) {
                return response()->json([
                    'available_instructors' => [],
                    'count' => 0,
                    'zone_error' => true,
                    'message' => 'No service zones found near your location.'
                ]);
            }

            // Get availabilities for instructors in this zone
            $availabilities = Availability::whereDate('date', $date)
                ->whereHas('instructor.zone', function ($query) use ($zone) {
                    $query->where('zones.id', $zone->id);
                })
                ->with(['instructor.zone', 'timeSlots'])
                ->get();


            // If no instructors in current zone, check zones by nearest first
            if ($availabilities->isEmpty()) {
                $zonesByDistance = $this->getZonesByDistance($lat, $lng);

                foreach ($zonesByDistance as $z) {
                    // skip the already-checked zone
                    if (isset($zone) && $z->id == $zone->id)
                        continue;

                    $availabilities = Availability::whereDate('date', $date)
                        ->whereHas('instructor.zone', function ($query) use ($z) {
                            $query->where('zones.id', $z->id);
                        })
                        ->with(['instructor.zone', 'timeSlots'])
                        ->get();

                    if ($availabilities->isNotEmpty()) {
                        $zone = $z; // update zone to the one we found instructor in
                        break;
                    }
                }
            }

            // Process time slots
            $results = $availabilities->map(function ($availability) use ($selectedTime, $date, $zone) {
                $matchingSlots = $this->findMatchingTimeSlots($availability, $selectedTime, $date);

                if ($matchingSlots->isNotEmpty()) {
                    return [
                        'instructor' => $availability->instructor,
                        'availability' => [
                            'id' => $availability->id,
                            'date' => $availability->date,
                            'time_slots' => $matchingSlots,
                            'zone_id' => $zone->id
                        ]
                    ];
                }
                return null;
            })->filter()->values();

            return response()->json([
                'available_instructors' => $results,
                'count' => $results->count(),
                'zone_error' => false,
                'zone_name' => $zone->name,
                'zone_distance' => isset($zone->distance) ? round($zone->distance / 1000, 2) : 0,
                'message' => $results->isEmpty() ? 'No available instructors found' : null
            ]);

        } catch (\Exception $e) {
            Log::error('Availability check failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);

            return response()->json([
                'error' => 'An error occurred while checking availability',
                'details' => env('APP_DEBUG') ? $e->getMessage() : null
            ], 500);
        }
    }

    // Helper method to find instructor if no instructor on user zone
    protected function getZonesByDistance($lat, $lng)
    {
        $zones = DB::table('zones')
            ->where('status', 1)
            ->select('id', 'name', 'coordinates')
            ->get();

        foreach ($zones as $zone) {
            $distance = $this->calculateApproximateDistance($lat, $lng, $zone->coordinates);
            $zone->distance = $distance * 1000; // meters
        }

        // sort zones by distance ascending
        return $zones->sortBy('distance')->values();
    }

    // Helper method to calculate approximate distance
    protected function calculateApproximateDistance($lat, $lng, $polygon)
    {
        if (!$polygon instanceof Polygon) {
            $polygon = Polygon::fromWkb($polygon);
        }

        /** @var \MatanYadaev\EloquentSpatial\Objects\LineString $ring */
        $ring = $polygon[0];   // because Polygon implements ArrayAccess

        /** @var \MatanYadaev\EloquentSpatial\Objects\Point $firstPoint */
        $firstPoint = $ring[0];

        $polyLat = $firstPoint->latitude;
        $polyLng = $firstPoint->longitude;

        // Haversine distance
        $earthRadius = 6371; // km
        $dLat = deg2rad($polyLat - $lat);
        $dLng = deg2rad($polyLng - $lng);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat)) * cos(deg2rad($polyLat)) *
            sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c; // km
    }

    // Helper method to find nearest zone excluding current zone
    protected function findNearestZone($lat, $lng, $excludeZoneId)
    {
        $allZones = DB::table('zones')
            ->where('status', 1)
            ->where('id', '!=', $excludeZoneId)
            ->select('id', 'name', 'coordinates')
            ->get();

        $nearestZone = null;
        $minDistance = PHP_FLOAT_MAX;

        foreach ($allZones as $zone) {
            $distance = $this->calculateApproximateDistance($lat, $lng, $zone->coordinates);

            if ($distance < $minDistance) {
                $minDistance = $distance;
                $nearestZone = $zone;
                $nearestZone->distance = $distance * 1000; // Convert to meters
            }
        }

        return $nearestZone;
    }

    // Helper method to find matching time slots
    protected function findMatchingTimeSlots($availability, $selectedTime, $date)
    {
        $matchingSlots = collect();

        foreach ($availability->timeSlots as $slot) {
            $from = Carbon::parse($slot->from_time);
            $to = Carbon::parse($slot->to_time);

            while ($from->copy()->addHours(2) <= $to) {
                $subSlotStart = $from->format('H:i:s');
                $subSlotEnd = $from->copy()->addHours(2)->format('H:i:s');

                if ($subSlotStart === $selectedTime) {
                    $isBooked = Booking::where('instructor_id', $availability->instructor_id)
                        ->whereDate('date', $date)
                        ->where(function ($query) use ($subSlotStart, $subSlotEnd) {
                            $query->whereBetween('from_time', [$subSlotStart, $subSlotEnd])
                                ->orWhereBetween('to_time', [$subSlotStart, $subSlotEnd])
                                ->orWhere(function ($q) use ($subSlotStart, $subSlotEnd) {
                                    $q->where('from_time', '<=', $subSlotStart)
                                        ->where('to_time', '>=', $subSlotEnd);
                                });
                        })
                        ->exists();

                    if (!$isBooked) {
                        $matchingSlots->push([
                            'from_time' => $subSlotStart,
                            'to_time' => $subSlotEnd,
                            'duration' => 120
                        ]);
                    }
                    break;
                }

                $from->addMinutes(30);
            }
        }

        return $matchingSlots;
    }

    public function allAvailabilities(Request $request)
    {
        $request->validate([
            'date' => 'required|date'
        ]);

        $date = Carbon::parse($request->input('date'))->format('Y-m-d');

        $availabilities = Availability::whereDate('date', $date)
            ->with(['instructor', 'timeSlots'])
            ->get();

        $results = $availabilities->map(function ($availability) use ($date) {
            $freeSlots = collect();

            foreach ($availability->timeSlots as $slot) {
                $from = Carbon::parse($slot->from_time);
                $to = Carbon::parse($slot->to_time);

                // Break time slot into 2-hour blocks
                while ($from->copy()->addHours(2) <= $to) {
                    $subFrom = $from->format('H:i:s');
                    $subTo = $from->copy()->addHours(2)->format('H:i:s');

                    $isBooked = Booking::where('instructor_id', $availability->instructor_id)
                        ->where('date', $date)
                        ->where(function ($query) use ($subFrom, $subTo) {
                            $query->whereBetween('from_time', [$subFrom, $subTo])
                                ->orWhereBetween('to_time', [$subFrom, $subTo])
                                ->orWhere(function ($q) use ($subFrom, $subTo) {
                                    $q->where('from_time', '<=', $subFrom)
                                        ->where('to_time', '>=', $subTo);
                                });
                        })->exists();

                    if (!$isBooked) {
                        $freeSlots->push([
                            'from_time' => $subFrom,
                            'to_time' => $subTo,
                        ]);
                    }

                    $from->addMinutes(30); // adjust granularity
                }
            }

            if ($freeSlots->isNotEmpty()) {
                return [
                    'instructor' => $availability->instructor,
                    'availability' => [
                        'id' => $availability->id,
                        'date' => $availability->date,
                        'time_slots' => $freeSlots,
                    ]
                ];
            }

            return null;
        })->filter()->values();

        return view('web.all-availabilities', [
            'availabilities' => $results,
            'date' => $date
        ]);
    }



}
