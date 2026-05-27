<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function __construct(private UserRepository $userRepo) {}

    public function index(Request $request): View
    {
        $customers = $this->userRepo->paginate($request->only(['search']));
        return view('admin.customers.index', compact('customers'));
    }

    public function show(int $id): View
    {
        $customer = $this->userRepo->find($id);
        $orders   = $customer->orders()->with('payment')->latest()->paginate(10);
        return view('admin.customers.show', compact('customer', 'orders'));
    }
}
