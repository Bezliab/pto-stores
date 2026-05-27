<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductRepository implements ProductRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 24): LengthAwarePaginator
    {
        $query = Product::with('category')
            ->active()
            ->when($filters['category'] ?? null, fn($q, $cat) => $q->whereHas('category', fn($q) => $q->where('slug', $cat)))
            ->when($filters['search']   ?? null, fn($q, $s)   => $q->where(fn($q) => $q->where('name', 'like', "%{$s}%")->orWhere('description', 'like', "%{$s}%")))
            ->when($filters['min_price'] ?? null, fn($q, $p) => $q->where('price', '>=', $p))
            ->when($filters['max_price'] ?? null, fn($q, $p) => $q->where('price', '<=', $p))
            ->when($filters['sort'] ?? 'newest', function ($q, $sort) {
                match ($sort) {
                    'price_asc'  => $q->orderBy('price'),
                    'price_desc' => $q->orderByDesc('price'),
                    'name'       => $q->orderBy('name'),
                    default      => $q->latest(),
                };
            });

        return $query->paginate($perPage)->withQueryString();
    }

    public function findBySlug(string $slug): Product
    {
        return Product::with(['category', 'reviews.user'])->where('slug', $slug)->firstOrFail();
    }

    public function featured(int $limit = 8): \Illuminate\Database\Eloquent\Collection
    {
        return Product::with('category')->active()->featured()->latest()->limit($limit)->get();
    }

    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function update(Product $product, array $data): Product
    {
        $product->update($data);
        return $product->fresh();
    }

    public function delete(Product $product): bool
    {
        return $product->delete();
    }

    public function decrementStock(int $productId, int $quantity): void
    {
        Product::where('id', $productId)->decrement('stock', $quantity);
    }
}
