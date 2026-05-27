<?php

namespace App\Http\Controllers\Store;

use App\Actions\Order\PlaceOrderAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Store\CheckoutRequest;
use App\Models\Address;
use App\Services\CartService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService    $cartService,
        private PaymentService $paymentService,
        private PlaceOrderAction $placeOrderAction,
    ) {}

    public function index(): View
    {
        $cart      = $this->cartService->totals(auth()->user());
        $addresses = auth()->user()->addresses()->get();
        return view('store.checkout', compact('cart', 'addresses'));
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        try {
            $shippingAddress = $request->only([
                'first_name', 'last_name', 'address_line1', 'address_line2',
                'city', 'state', 'phone',
            ]);
            $shippingAddress['country'] = 'Nigeria';

            if ($request->boolean('save_address')) {
                Address::updateOrCreate(
                    ['user_id' => auth()->id(), 'is_default' => true],
                    array_merge($shippingAddress, ['label' => 'Home', 'user_id' => auth()->id(), 'is_default' => true])
                );
            }

            $order = $this->placeOrderAction->execute(auth()->user(), [
                'shipping_address' => $shippingAddress,
                'coupon_code'      => $request->coupon_code,
                'notes'            => $request->notes,
            ]);

            $payment = $this->paymentService->initiate($order);

            return redirect($payment['authorization_url']);
        } catch (\Exception $e) {
            return back()->withErrors($e->getMessage());
        }
    }
}
