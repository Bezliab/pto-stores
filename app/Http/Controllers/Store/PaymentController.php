<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $paymentService) {}

    public function callback(Request $request): RedirectResponse
    {
        $reference = $request->query('reference');

        try {
            $payment = $this->paymentService->verify($reference);

            if ($payment->status === \App\Models\Payment::STATUS_SUCCESS) {
                return redirect()->route('customer.orders.show', $payment->order->order_number)
                    ->with('success', 'Payment successful! Your order is confirmed.');
            }

            return redirect()->route('cart.index')->with('error', 'Payment was not successful. Please try again.');
        } catch (\Exception $e) {
            return redirect()->route('cart.index')->with('error', 'Payment verification failed.');
        }
    }

    public function webhook(Request $request): \Illuminate\Http\Response
    {
        $signature = hash_hmac('sha512', $request->getContent(), config('services.paystack.secret_key'));

        if ($signature !== $request->header('x-paystack-signature')) {
            return response('Unauthorized', 401);
        }

        $payload = $request->json()->all();

        if ($payload['event'] === 'charge.success') {
            $this->paymentService->verify($payload['data']['reference']);
        }

        return response('OK', 200);
    }
}
