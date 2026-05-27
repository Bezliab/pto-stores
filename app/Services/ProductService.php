<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;

class ProductService
{
    public function __construct(private ProductRepositoryInterface $repo) {}

    public function create(array $data): Product
    {
        $data['slug']   = Str::slug($data['name']);
        $data['images'] = $this->handleImages($data['images'] ?? []);
        return $this->repo->create($data);
    }

    public function update(Product $product, array $data): Product
    {
        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        if (!empty($data['images'])) {
            $data['images'] = $this->handleImages($data['images']);
        }
        return $this->repo->update($product, $data);
    }

    public function delete(Product $product): bool
    {
        return $this->repo->delete($product);
    }

    private function handleImages(array $images): array
    {
        $paths = [];
        foreach ($images as $image) {
            if ($image instanceof UploadedFile) {
                $paths[] = $image->store('products', 'public');
            } elseif (is_string($image)) {
                $paths[] = $image;
            }
        }
        return $paths;
    }
}
