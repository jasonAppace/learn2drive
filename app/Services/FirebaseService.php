<?php

namespace App\Services;

use App\Models\DriverLocation;
use App\Models\JobTruckLocation;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Database;

class FirebaseService
{
    protected Database $database;

    public function __construct()
    {
        $this->database = (new Factory)
            ->withServiceAccount(base_path('learn2drive-cfc1b-firebase-adminsdk-fbsvc-0aaf1054b5.json'))
            ->withDatabaseUri('https://learn2drive-cfc1b-default-rtdb.firebaseio.com')
            ->createDatabase();
    }

    public function syncLocationsToDatabase($bookingId, $round, $driverId)
    {
        $ref = $this->database->getReference("locations/booking_{$bookingId}");
        $locations = $ref->getValue();

        if (!is_array($locations)) {
            return;
        }

        $locationArray = array_map(
            function ($timestamp, $location) {
                return [
                    'lat' => $location['lat'] ?? 0,
                    'lng' => $location['lng'] ?? 0,
                    'timestamp' => (int) $timestamp,
                ];
            },
            array_keys($locations),
            $locations
        );

        $ref->remove();
    }
}
