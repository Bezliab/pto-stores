<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __construct(private ProductRepositoryInterface $productRepo) {}

    public function __invoke(Request $request): View
    {
        $query    = $request->string('q');
        $products = $this->productRepo->paginate(['search' => $query], 24);
        return view('store.products.index', ['products' => $products, 'filters' => ['search' => $query], 'categories' => collect()]);
    }
}
