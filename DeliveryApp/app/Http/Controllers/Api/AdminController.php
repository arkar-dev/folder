<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Order;
use Illuminate\Http\JsonResponse;

class AdminController extends Controller
{
    public function fleet(): JsonResponse
    {
        $drivers = Driver::with('user')
            ->select('id', 'user_id', 'vehicle_type', 'is_available', 'current_latitude', 'current_longitude')
            ->get();

        return response()->json([
            'drivers' => $drivers,
        ]);
    }

    public function orders(): JsonResponse
    {
        $orders = Order::with('customer', 'merchant', 'driver', 'delivery')
            ->latest()
            ->limit(100)
            ->get();

        return response()->json([
            'orders' => $orders,
        ]);
    }

    public function zones(): JsonResponse
    {
        return response()->json([
            'zones' => [],
        ]);
    }
}

