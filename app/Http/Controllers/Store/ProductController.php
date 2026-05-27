<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\ReviewRequest;
use App\Models\Category;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private ProductRepositoryInterface $productRepo) {}

    public function index(Request $request): View
    {
        $filters    = $request->only(['category', 'search', 'min_price', 'max_price', 'sort']);
        $products   = $this->productRepo->paginate($filters, 24);
        $categories = Category::where('is_active', true)->withCount('products')->get();

        return view('store.products.index', compact('products', 'categories', 'filters'));
    }

    public function show(string $slug): View
    {
        $product  = $this->productRepo->findBySlug($slug);
        $related  = $this->productRepo->paginate(['category' => $product->category->slug], 4)->items();
        $reviews  = $product->reviews()->with('user')->where('is_approved', true)->latest()->paginate(5);

        return view('store.products.show', compact('product', 'related', 'reviews'));
    }

    public function storeReview(ReviewRequest $request, string $slug): RedirectResponse
    {
        $product = $this->productRepo->findBySlug($slug);

        $product->reviews()->create([
            'user_id' => auth()->id(),
            'rating'  => $request->rating,
            'title'   => $request->title,
            'body'    => $request->body,
        ]);

        return back()->with('success', 'Review submitted. It will appear after approval.');
    }
}
