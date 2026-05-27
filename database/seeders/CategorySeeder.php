<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics',   'slug' => 'electronics',   'sort_order' => 1],
            ['name' => 'Fashion',        'slug' => 'fashion',        'sort_order' => 2],
            ['name' => 'Home & Living',  'slug' => 'home-living',    'sort_order' => 3],
            ['name' => 'Sports',         'slug' => 'sports',         'sort_order' => 4],
            ['name' => 'Beauty',         'slug' => 'beauty',         'sort_order' => 5],
            ['name' => 'Books',          'slug' => 'books',          'sort_order' => 6],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], array_merge($category, ['is_active' => true]));
        }
    }
}
