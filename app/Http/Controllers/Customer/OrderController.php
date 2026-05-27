<?php

namespace App\Http\Controllers\Customer;

use App\Actions\Order\CancelOrderAction;
use App\Http\Controllers\Controller;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private OrderRepositoryInterface $orderRepo,
        private CancelOrderAction        $cancelOrderAction,
    ) {}

    public function index(): View
    {
        $orders = $this->orderRepo->forUser(auth()->user());
        return view('customer.orders.index', compact('orders'));
    }

    public function show(string $orderNumber): View
    {
        $order = $this->orderRepo->findByNumber($orderNumber);
        $this->authorize('view', $order);
        return view('customer.orders.show', compact('order'));
    }

    public function cancel(string $orderNumber): RedirectResponse
    {
        $order = $this->orderRepo->findByNumber($orderNumber);
        $this->authorize('cancel', $order);

        try {
            $this->cancelOrderAction->execute($order);
            return back()->with('success', 'Order cancelled successfully.');
        } catch (\Exception $e) {
            return back()->withErrors($e->getMessage());
        }
    }
}
