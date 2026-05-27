<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private ProductRepositoryInterface $productRepo) {}

    public function index(): View
    {
        return view('store.home', [
            'banners'    => Banner::active()->get(),
            'featured'   => $this->productRepo->featured(8),
            'categories' => Category::where('is_active', true)->where('parent_id', null)->withCount('products')->orderBy('sort_order')->limit(8)->get(),
            'newArrivals'=> $this->productRepo->paginate(['sort' => 'newest'], 4)->items(),
        ]);
    }
}
