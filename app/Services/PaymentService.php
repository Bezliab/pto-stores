<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Services\Gateways\PaystackGateway;

class PaymentService
{
    public function __construct(private PaystackGateway $paystack) {}

    public function initiate(Order $order): array
    {
        $reference = $this->paystack->initialize([
            'email'     => $order->user->email,
            'amount'    => (int) ($order->total * 100),
            'reference' => 'PTO-PAY-' . $order->order_number . '-' . time(),
            'callback_url' => route('payment.callback'),
            'metadata'  => ['order_number' => $order->order_number],
        ]);

        Payment::create([
            'order_id'  => $order->id,
            'reference' => $reference['reference'],
            'gateway'   => Payment::GATEWAY_PAYSTACK,
            'amount'    => $order->total,
            'status'    => Payment::STATUS_PENDING,
        ]);

        return $reference;
    }

    public function verify(string $reference): Payment
    {
        $payment = Payment::where('reference', $reference)->firstOrFail();
        $result  = $this->paystack->verify($reference);

        $status = $result['status'] === 'success' ? Payment::STATUS_SUCCESS : Payment::STATUS_FAILED;

        $payment->update([
            'status'           => $status,
            'gateway_response' => $result,
            'paid_at'          => $status === Payment::STATUS_SUCCESS ? now() : null,
        ]);

        if ($status === Payment::STATUS_SUCCESS) {
            $payment->order->update(['status' => Order::STATUS_CONFIRMED]);
        }

        return $payment;
    }
}
