<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'shopify_product_id' => 'gid://shopify/Product/1001',
                'title' => 'Premium Wireless Headphones',
                'price' => 129.99,
                'description' => 'High-quality wireless headphones with active noise cancellation, 30-hour battery life, and premium sound quality. Perfect for work and travel.',
                'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400',
            ],
            [
                'shopify_product_id' => 'gid://shopify/Product/1002',
                'title' => 'Ergonomic Mechanical Keyboard',
                'price' => 89.99,
                'description' => 'A premium mechanical keyboard with RGB backlighting, tactile switches, and ergonomic split design. Ideal for developers and gamers.',
                'image_url' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=400',
            ],
            [
                'shopify_product_id' => 'gid://shopify/Product/1003',
                'title' => 'Smart Desk Lamp with USB Charging',
                'price' => 49.99,
                'description' => 'Modern LED desk lamp with adjustable color temperature, built-in USB-C charging port, and touch controls. Improves focus and reduces eye strain.',
                'image_url' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=400',
            ],
        ];

        foreach ($products as $productData) {
            Product::firstOrCreate(
                ['shopify_product_id' => $productData['shopify_product_id']],
                $productData
            );
        }

        $this->command->info('✅ 3 products seeded successfully.');
    }
}
