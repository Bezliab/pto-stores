<?php

namespace App\Listeners;

use App\Events\PaymentVerified;
use Illuminate\Support\Facades\Log;

class LogPaymentVerified
{
    public function handle(PaymentVerified $event): void
    {
        Log::info('Payment verified', [
            'reference' => $event->payment->reference,
            'order'     => $event->payment->order->order_number,
            'amount'    => $event->payment->amount,
        ]);
    }
}
