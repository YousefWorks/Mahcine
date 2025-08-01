<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\News;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Products
        $products = [
            [
                'name' => 'Strawberry',
                'description' => 'Fresh and sweet strawberries, perfect for desserts and smoothies.',
                'price' => 85.00,
                'image' => 'product-img-1.jpg',
                'category' => 'strawberry',
                'featured' => true,
                'stock' => 50
            ],
            [
                'name' => 'Berry',
                'description' => 'Delicious mixed berries rich in antioxidants and vitamins.',
                'price' => 70.00,
                'image' => 'product-img-2.jpg',
                'category' => 'berry',
                'featured' => true,
                'stock' => 75
            ],
            [
                'name' => 'Lemon',
                'description' => 'Fresh organic lemons perfect for cooking and beverages.',
                'price' => 35.00,
                'image' => 'product-img-3.jpg',
                'category' => 'lemon',
                'featured' => true,
                'stock' => 100
            ],
            [
                'name' => 'Orange',
                'description' => 'Sweet and juicy oranges packed with vitamin C.',
                'price' => 45.00,
                'image' => 'product-img-4.jpg',
                'category' => 'orange',
                'featured' => false,
                'stock' => 80
            ],
            [
                'name' => 'Apple',
                'description' => 'Crisp and fresh apples, perfect for healthy snacking.',
                'price' => 55.00,
                'image' => 'product-img-5.jpg',
                'category' => 'apple',
                'featured' => false,
                'stock' => 90
            ],
            [
                'name' => 'Banana',
                'description' => 'Ripe and sweet bananas, great for smoothies and baking.',
                'price' => 25.00,
                'image' => 'product-img-6.jpg',
                'category' => 'banana',
                'featured' => false,
                'stock' => 120
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Seed News
        $news = [
            [
                'title' => 'Fresh Organic Fruits Now Available',
                'excerpt' => 'We are excited to announce that our fresh organic fruits are now available in all our stores.',
                'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
                'image' => 'news-bg-1.jpg',
                'slug' => 'fresh-organic-fruits-now-available',
                'published' => true
            ],
            [
                'title' => 'New Seasonal Fruits Arriving',
                'excerpt' => 'Get ready for the new season with our fresh selection of seasonal fruits.',
                'content' => 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
                'image' => 'news-bg-2.jpg',
                'slug' => 'new-seasonal-fruits-arriving',
                'published' => true
            ],
            [
                'title' => 'Health Benefits of Fresh Fruits',
                'excerpt' => 'Discover the amazing health benefits of consuming fresh fruits daily.',
                'content' => 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.',
                'image' => 'news-bg-3.jpg',
                'slug' => 'health-benefits-of-fresh-fruits',
                'published' => true
            ]
        ];

        foreach ($news as $article) {
            News::create($article);
        }
    }
}