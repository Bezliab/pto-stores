<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        $wishlist = auth()->user()->wishlist()->with('product')->latest()->paginate(12);
        return view('customer.wishlist', compact('wishlist'));
    }

    public function toggle(Request $request): RedirectResponse
    {
        $request->validate(['product_id' => 'required|exists:products,id']);

        $existing = Wishlist::where('user_id', auth()->id())
            ->where('product_id', $request->product_id)->first();

        if ($existing) {
            $existing->delete();
            $msg = 'Removed from wishlist.';
        } else {
            Wishlist::create(['user_id' => auth()->id(), 'product_id' => $request->product_id]);
            $msg = 'Added to wishlist.';
        }

        return back()->with('success', $msg);
    }
}
