<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MerchantController extends Controller
{
    public function orders(Request $request): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        /** @var \App\Models\Merchant|null $merchant */
        $merchant = Merchant::where('user_id', $user->id)->firstOrFail();

        $orders = Order::with('customer', 'driver', 'delivery')
            ->where('merchant_id', $merchant->id)
            ->latest()
            ->limit(50)
            ->get();

        return response()->json([
            'orders' => $orders,
        ]);
    }

    public function storeMenuItem(Request $request): JsonResponse
    {
        // Placeholder; you can attach this to a dedicated menu_items table.
        $data = $request->validate([
            'name' => ['required', 'string'],
            'price' => ['required', 'numeric'],
        ]);

        return response()->json([
            'menu_item' => $data,
        ]);
    }
}

