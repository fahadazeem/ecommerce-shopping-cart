<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductsTableSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Electronics
            ['Laptop Pro', 'High-performance laptop with 16GB RAM, 512GB SSD', 1299.99, 50, 10],
            ['Wireless Mouse', 'Ergonomic wireless mouse with adjustable DPI', 49.99, 100, 20],
            ['Mechanical Keyboard', 'RGB mechanical keyboard with blue switches', 89.99, 75, 15],
            ['Monitor 27"', '4K UHD monitor with HDR support', 399.99, 30, 5],
            ['Bluetooth Headphones', 'Noise-cancelling over-ear headphones', 199.99, 60, 12],
            
            // Clothing
            ['Cotton T-Shirt', '100% cotton crew neck t-shirt', 24.99, 200, 40],
            ['Jeans', 'Slim fit denim jeans', 59.99, 150, 30],
            ['Winter Jacket', 'Waterproof winter jacket with hood', 129.99, 80, 16],
            ['Running Shoes', 'Lightweight running shoes with cushioning', 89.99, 120, 24],
            ['Formal Shirt', 'Classic fit formal shirt', 44.99, 180, 36],
            
            // Home & Garden
            ['Coffee Maker', 'Programmable coffee maker with thermal carafe', 79.99, 90, 18],
            ['Air Purifier', 'HEPA air purifier for large rooms', 249.99, 40, 8],
            ['Gardening Tools Set', '6-piece stainless steel gardening set', 39.99, 150, 30],
            ['Desk Lamp', 'LED desk lamp with adjustable brightness', 34.99, 200, 40],
            ['Cookware Set', '10-piece non-stick cookware set', 199.99, 25, 5],
        ];

        // Create predefined products
        foreach ($products as $product) {
            Product::create([
                'name' => $product[0],
                'description' => $product[1],
                'price' => $product[2],
                'stock_quantity' => $product[3],
                'low_stock_threshold' => $product[4],
            ]);
        }

        // Create additional random products to reach 100
        for ($i = count($products); $i < 100; $i++) {
            Product::create([
                'name' => $this->generateProductName(),
                'description' => $this->generateDescription(),
                'price' => rand(999, 99999) / 100,
                'stock_quantity' => rand(0, 200),
                'low_stock_threshold' => rand(5, 20),
            ]);
        }

        $this->command->info('✅ 100 products seeded successfully!');
    }

    private function generateProductName(): string
    {
        $adjectives = ['Premium', 'Pro', 'Ultra', 'Smart', 'Advanced', 'Elite', 'Essential', 'Professional'];
        $nouns = ['Laptop', 'Mouse', 'Keyboard', 'Headphones', 'Monitor', 'Charger', 'Speaker', 'Tablet', 
                 'Watch', 'Camera', 'Drone', 'Router', 'Hard Drive', 'SSD', 'RAM'];
        
        return $adjectives[array_rand($adjectives)] . ' ' . $nouns[array_rand($nouns)] . ' ' . rand(100, 999);
    }

    private function generateDescription(): string
    {
        $descriptions = [
            'High-quality product with excellent performance and durability.',
            'Designed for comfort and efficiency in everyday use.',
            'Latest technology with superior build quality and features.',
            'Perfect for both beginners and professional users.',
            'Energy-efficient design with long-lasting battery life.',
            'Premium materials used for maximum reliability.',
            'Easy to use with intuitive controls and setup.',
            'Compact and portable design for convenience.',
        ];
        
        return $descriptions[array_rand($descriptions)];
    }
}