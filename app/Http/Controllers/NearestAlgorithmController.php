<?php

namespace App\Http\Controllers;

use App\Models\College;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NearestAlgorithmController extends Controller
{
    public function index()
    {
        return view('home.nearest', ['colleges' => collect()]);
    }

// Haversine formula to calculate distance between two points
    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // in km
        $lat1 = deg2rad($lat1);
        $lon1 = deg2rad($lon1);
        $lat2 = deg2rad($lat2);
        $lon2 = deg2rad($lon2);

        $dlat = $lat2 - $lat1;
        $dlon = $lon2 - $lon1;

        $a = sin($dlat / 2) ** 2 + cos($lat1) * cos($lat2) * sin($dlon / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    public function findNearestCollege(Request $request)
    {
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');
        $radius = 500; // km

        if (!$latitude || !$longitude) {
            return response()->json(['error' => 'Latitude and Longitude required'], 400);
        }

// Get colleges with distance calculation
        $colleges = DB::table('colleges')
            ->select('*', DB::raw("
(6371 * acos(
cos(radians(?))
* cos(radians(latitude))
* cos(radians(longitude) - radians(?))
+ sin(radians(?))
* sin(radians(latitude))
)) AS distance
"))
            ->setBindings([$latitude, $longitude, $latitude])
            ->having('distance', '<=', $radius)
            ->orderBy('distance', 'asc')
            ->get();

// Check if AJAX request
        if ($request->ajax()) {
            return view('partials.college_list', compact('colleges'))->render();
        }

        return view('home.nearest', compact('colleges'));
    }
}
