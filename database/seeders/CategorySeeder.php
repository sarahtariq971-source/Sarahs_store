<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Handmade Jewelry'],
            ['name' => 'Ceramics & Pottery'],
            ['name' => 'Home Decor'],
            ['name' => 'Textile & Fabric'],
            ['name' => 'Art & Prints'],
            ['name' => 'Wood Crafts'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => 'Beautiful handmade ' . strtolower($category['name']) . ' items.',
            ]);
        }
    }
}