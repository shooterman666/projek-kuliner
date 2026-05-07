<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\PlaceModel;

class Kuliner extends ResourceController
{
    public function index()
    {
        $lat = $this->request->getGet('lat');
        $lng = $this->request->getGet('lng');
        $radius = $this->request->getGet('radius'); // in km

        $placeModel = new PlaceModel();

        // If lat, lng, radius are provided, filter by distance using Haversine formula
        // Since we need to use Haversine in SQL or PHP, for simplicity and CI4, we'll do basic query then filter in PHP
        // if dataset is large, raw query with Haversine is better.
        
        $places = $placeModel->where('status', 'approved')->findAll();

        if ($lat && $lng && $radius) {
            $filteredPlaces = [];
            foreach ($places as $place) {
                $dist = $this->calculateDistance($lat, $lng, $place['lat'], $place['lng']);
                if ($dist <= $radius) {
                    $place['distance_km'] = round($dist, 2);
                    $filteredPlaces[] = $place;
                }
            }
            $places = $filteredPlaces;
        }

        return $this->respond([
            'status' => 200,
            'message' => 'Success retrieve data',
            'data' => $places
        ]);
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        $dist = $earthRadius * $c;
        return $dist;
    }
}
