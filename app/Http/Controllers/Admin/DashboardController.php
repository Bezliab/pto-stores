<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\UserRepository;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private OrderRepositoryInterface $orderRepo,
        private UserRepository           $userRepo,
    ) {}

    public function index(): View
    {
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();

        return view('admin.dashboard', [
            'totalRevenue'     => $this->orderRepo->revenueByPeriod($monthStart, $today),
            'totalOrders'      => Order::count(),
            'pendingOrders'    => Order::where('status', Order::STATUS_PENDING)->count(),
            'totalCustomers'   => $this->userRepo->totalCustomers(),
            'totalProducts'    => Product::count(),
            'lowStockProducts' => Product::where('stock', '<=', 5)->where('is_active', true)->count(),
            'recentOrders'     => $this->orderRepo->paginate([], 10)->items(),
            'topProducts'      => Product::withCount('orderItems')->orderByDesc('order_items_count')->limit(5)->get(),
        ]);
    }
}
