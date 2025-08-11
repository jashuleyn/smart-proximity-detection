<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\ProximityCheck;

class ProximityController extends Controller
{
    public function home()
    {
        return view('proximity.home', [
            'warehouse' => [
                'lat' => (float) env('WAREHOUSE_LAT', 14.5995),
                'lng' => (float) env('WAREHOUSE_LNG', 120.9842),
            ],
            'presets' => [100, 250, 500, 1000]
        ]);
    }

    public function check(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lng' => 'required|numeric|between:-180,180',
            'radius' => 'required|integer|min:50|max:5000'
        ]);

        $api = rtrim(env('PROXIMITY_API_BASE'), '/');
        $payload = [
            'warehouse' => [env('WAREHOUSE_LAT'), env('WAREHOUSE_LNG')],
            'delivery' => [(float)$request->lat, (float)$request->lng],
            'radius' => (int)$request->radius,
        ];

        $resp = Http::timeout(10)->post($api.'/check_proximity', $payload);
        
        abort_unless($resp->ok(), 502, 'Proximity service unavailable');
        
        $data = $resp->json();

        // Persist to history - use the request data and API response
        ProximityCheck::create([
            'lat' => (float)$request->lat,
            'lng' => (float)$request->lng,
            'radius' => (int)$request->radius,
            'distance' => $data['distance'],
            'status' => $data['within_range'] ? 'Within Range' : 'Out of Range'
        ]);

        return view('proximity.result', compact('data'));
    }

    public function history()
    {
        $items = ProximityCheck::latest()->paginate(20);
        return view('proximity.history', compact('items'));
    }
}