<?php

namespace App\Repositories\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Product;

interface ProductRepositoryInterface
{
    public function paginate(array $filters = [], int $perPage = 24): LengthAwarePaginator;
    public function findBySlug(string $slug): Product;
    public function featured(int $limit = 8): \Illuminate\Database\Eloquent\Collection;
    public function create(array $data): Product;
    public function update(Product $product, array $data): Product;
    public function delete(Product $product): bool;
    public function decrementStock(int $productId, int $quantity): void;
}
