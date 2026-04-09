<?php

namespace App\Http\Controllers\Api;

use App\Events\DriverAssigned;
use App\Events\OrderCreated;
use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Driver;
use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OrderController extends Controller
{
    public function __construct(
        protected PaymentService $payments,
    ) {}

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'merchant_id' => ['required', 'integer', 'exists:merchants,id'],
            'type' => ['required', 'in:food,parcel'],
            'items' => ['nullable', 'array'],
            'delivery_address' => ['required', 'array'],
            'pickup_address' => ['nullable', 'array'],
            'subtotal' => ['required', 'numeric'],
            'delivery_fee' => ['required', 'numeric'],
            'total' => ['required', 'numeric'],
        ]);

        /** @var \App\Models\User $user */
        $user = $request->user();

        $order = Order::create([
            'customer_id' => $user->id,
            'merchant_id' => $data['merchant_id'],
            'type' => $data['type'],
            'status' => 'created',
            'payment_status' => 'pending',
            'items' => $data['items'] ?? [],
            'delivery_address' => $data['delivery_address'],
            'pickup_address' => $data['pickup_address'] ?? null,
            'subtotal' => $data['subtotal'],
            'delivery_fee' => $data['delivery_fee'],
            'total' => $data['total'],
        ]);

        $delivery = Delivery::create([
            'order_id' => $order->id,
            'status' => 'created',
        ]);

        event(new OrderCreated($order));

        return response()->json([
            'order' => $order->load('merchant', 'delivery'),
        ], Response::HTTP_CREATED);
    }

    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:accepted,preparing,picked_up,en_route,delivered,cancelled'],
            'driver_id' => ['nullable', 'integer', 'exists:drivers,id'],
        ]);

        if (isset($data['driver_id'])) {
            $driver = Driver::findOrFail($data['driver_id']);
            $order->driver()->associate($driver);
            event(new DriverAssigned($order));
        }

        $order->status = $data['status'];
        $order->save();

        if ($data['status'] === 'delivered' && $order->payment_status === 'authorized') {
            $this->payments->capturePayment($order, $order->id.'-tx');
            $order->payment_status = 'captured';
            $order->save();
        }

        return response()->json([
            'order' => $order->fresh()->load('merchant', 'driver', 'delivery'),
        ]);
    }
}

