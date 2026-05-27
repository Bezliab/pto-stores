<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private OrderRepositoryInterface $orderRepo) {}

    public function index(): View
    {
        $user   = auth()->user();
        $orders = $this->orderRepo->forUser($user, 5);

        return view('customer.dashboard', [
            'user'         => $user,
            'recentOrders' => $orders,
            'totalOrders'  => $user->orders()->count(),
            'totalSpent'   => $user->orders()->where('status', '!=', 'cancelled')->sum('total'),
            'wishlistCount'=> $user->wishlist()->count(),
        ]);
    }
}
