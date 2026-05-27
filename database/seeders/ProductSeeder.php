<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $electronics = Category::where('slug', 'electronics')->first();
        $fashion     = Category::where('slug', 'fashion')->first();

        $products = [
            ['name' => 'Wireless Bluetooth Earbuds', 'price' => 25000, 'compare_price' => 35000, 'stock' => 50, 'category_id' => $electronics?->id, 'is_featured' => true],
            ['name' => 'Smart Watch Pro',             'price' => 85000, 'compare_price' => null,   'stock' => 20, 'category_id' => $electronics?->id, 'is_featured' => true],
            ['name' => 'USB-C Fast Charger 65W',      'price' => 8500,  'compare_price' => 12000,  'stock' => 100,'category_id' => $electronics?->id, 'is_featured' => false],
            ['name' => 'Classic Slim Polo',           'price' => 6500,  'compare_price' => null,   'stock' => 75, 'category_id' => $fashion?->id,     'is_featured' => true],
            ['name' => 'Leather Sneakers',            'price' => 32000, 'compare_price' => 42000,  'stock' => 30, 'category_id' => $fashion?->id,     'is_featured' => true],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['slug' => Str::slug($product['name'])], array_merge($product, [
                'slug'        => Str::slug($product['name']),
                'description' => 'Premium quality product. Built to last with excellent craftsmanship.',
                'is_active'   => true,
                'images'      => [],
            ]));
        }
    }
}
