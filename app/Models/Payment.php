<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id', 'reference', 'gateway', 'amount', 'status', 'gateway_response', 'paid_at',
    ];

    protected $casts = [
        'amount'           => 'decimal:2',
        'gateway_response' => 'array',
        'paid_at'          => 'datetime',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_SUCCESS = 'success';
    const STATUS_FAILED  = 'failed';

    const GATEWAY_PAYSTACK     = 'paystack';
    const GATEWAY_FLUTTERWAVE  = 'flutterwave';

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
