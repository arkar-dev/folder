<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    protected $fillable = [
        'order_id',
        'status',
        'route_metadata',
        'pod_metadata',
        'pod_photo_path',
        'pod_signature_path',
    ];

    protected $casts = [
        'route_metadata' => 'array',
        'pod_metadata' => 'array',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

