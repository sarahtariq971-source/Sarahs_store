<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'category_name' => 'Handmade Jewelry',
                'name' => 'Sterling Silver Pendant',
                'description' => 'Beautiful handmade sterling silver pendant with a unique design. Each piece is carefully crafted and polished to perfection.',
                'price' => 89.99,
                'stock' => 15,
                'image' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=400',
            ],
            [
                'category_name' => 'Ceramics & Pottery',
                'name' => 'Hand-thrown Ceramic Vase',
                'description' => 'Elegant hand-thrown ceramic vase with a stunning glaze finish. Perfect for displaying fresh flowers.',
                'price' => 65.00,
                'stock' => 10,
                'image' => 'https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=400',
            ],
            [
                'category_name' => 'Home Decor',
                'name' => 'Macrame Wall Hanging',
                'description' => 'Intricately crafted macrame wall hanging. This bohemian-style piece adds warmth and texture to any room.',
                'price' => 55.50,
                'stock' => 20,
                'image' => 'https://images.unsplash.com/photo-1558609896-072d967b2d01?w=400',
            ],
            [
                'category_name' => 'Textile & Fabric',
                'name' => 'Handwoven Cotton Throw',
                'description' => 'Soft and cozy handwoven cotton throw blanket. Perfect for snuggling up on the couch.',
                'price' => 120.00,
                'stock' => 8,
                'image' => 'https://images.unsplash.com/photo-1548624313-6c2bce1d2ef1?w=400',
            ],
            [
                'category_name' => 'Art & Prints',
                'name' => 'Original Watercolor Painting',
                'description' => 'Original watercolor painting on premium paper. Each piece is unique and signed by the artist.',
                'price' => 150.00,
                'stock' => 5,
                'image' => 'https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?w=400',
            ],
            [
                'category_name' => 'Wood Crafts',
                'name' => 'Hand-carved Wooden Bowl',
                'description' => 'Beautiful hand-carved wooden bowl made from sustainable wood. Each bowl has its own unique grain pattern.',
                'price' => 78.99,
                'stock' => 12,
                'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400',
            ],
        ];

        foreach ($products as $productData) {
            $category = Category::where('name', $productData['category_name'])->first();
            
            if ($category) {
                Product::create([
                    'category_id' => $category->id,
                    'name' => $productData['name'],
                    'slug' => Str::slug($productData['name']),
                    'description' => $productData['description'],
                    'price' => $productData['price'],
                    'stock' => $productData['stock'],
                    'image' => $productData['image'],
                    'is_active' => true,
                ]);
            }
        }
    }
}