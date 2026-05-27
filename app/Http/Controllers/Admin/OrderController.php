<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendOrderStatusEmail;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private OrderRepositoryInterface $orderRepo) {}

    public function index(Request $request): View
    {
        $orders = $this->orderRepo->paginate($request->only(['status', 'search']));
        return view('admin.orders.index', compact('orders'));
    }

    public function show(string $orderNumber): View
    {
        $order = $this->orderRepo->findByNumber($orderNumber);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate(['status' => 'required|in:' . implode(',', array_keys(Order::STATUSES))]);
        $this->orderRepo->updateStatus($order, $request->status);
        SendOrderStatusEmail::dispatch($order);
        return back()->with('success', 'Order status updated.');
    }
}
