<?php

namespace App\Services;

use App\Models\Merchant;
use App\Models\Order;

class PaymentService
{
    public function authorizePayment(Order $order, array $paymentData): array
    {
        // Integration-ready stub. Plug in your gateway here.
        return [
            'status' => 'authorized',
            'transaction_id' => 'stub-'.uniqid(),
        ];
    }

    public function capturePayment(Order $order, string $transactionId): array
    {
        return [
            'status' => 'captured',
            'transaction_id' => $transactionId,
        ];
    }

    public function payoutMerchant(Merchant $merchant, float $amount): array
    {
        return [
            'status' => 'queued',
            'merchant_id' => $merchant->id,
            'amount' => $amount,
        ];
    }
}

