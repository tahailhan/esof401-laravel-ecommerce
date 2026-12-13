<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@mysite.com')->first();
        if (! $admin) {
            return;
        }

        $laptops = Category::firstOrCreate(
            ['title' => 'Laptops'],
            ['parent_id' => 0, 'keywords' => 'laptop,ultrabook,dev', 'description' => 'Developer laptops', 'status' => true]
        );
        $smartphones = Category::firstOrCreate(
            ['title' => 'Smartphones'],
            ['parent_id' => 0, 'keywords' => 'phone,mobile,5g', 'description' => 'Flagship smartphones', 'status' => true]
        );
        $audio = Category::firstOrCreate(
            ['title' => 'Audio'],
            ['parent_id' => 0, 'keywords' => 'headphones,anc,audio', 'description' => 'Wireless audio gear', 'status' => true]
        );

        $items = [
            [
                'category_id' => $laptops->id,
                'title' => 'ProBook 14 Developer Edition',
                'keywords' => 'laptop,probook,14-inch',
                'description' => 'Lightweight 14-inch laptop with 32GB RAM and NVMe SSD.',
                'detail' => 'Built for Docker containers, CI/CD pipelines, and full-stack software engineering.',
                'price' => 1499.00,
                'stock' => 18,
                'min_stock' => 3,
                'discount' => 100.00,
            ],
            [
                'category_id' => $laptops->id,
                'title' => 'UltraSlim Air M-Series 13',
                'keywords' => 'laptop,ultraslim,portable',
                'description' => 'Silent fanless ultrabook with all-day battery life.',
                'detail' => 'Ideal for university coursework, cloud deployments, and mobile productivity.',
                'price' => 1199.00,
                'stock' => 24,
                'min_stock' => 5,
                'discount' => 50.00,
            ],
            [
                'category_id' => $smartphones->id,
                'title' => 'PixelWave 9 Pro 5G',
                'keywords' => 'smartphone,5g,camera',
                'description' => 'Flagship smartphone with OLED 120Hz display and triple camera.',
                'detail' => '256GB storage, fast charging, and water-resistant aluminum chassis.',
                'price' => 899.00,
                'stock' => 32,
                'min_stock' => 5,
                'discount' => 0.00,
            ],
            [
                'category_id' => $smartphones->id,
                'title' => 'NovaPhone S25 Compact',
                'keywords' => 'smartphone,compact,oled',
                'description' => 'Compact powerhouse smartphone with dual SIM and wireless charging.',
                'detail' => '128GB storage, 5G ready, crisp AMOLED screen.',
                'price' => 749.00,
                'stock' => 14,
                'min_stock' => 2,
                'discount' => 40.00,
            ],
            [
                'category_id' => $audio->id,
                'title' => 'StudioQuiet ANC Headphones',
                'keywords' => 'headphones,anc,bluetooth',
                'description' => 'Active noise-cancelling over-ear headphones with 40h battery.',
                'detail' => 'Multipoint Bluetooth 5.3, USB-C fast charge, memory foam earcups.',
                'price' => 299.00,
                'stock' => 40,
                'min_stock' => 5,
                'discount' => 20.00,
            ],
            [
                'category_id' => $audio->id,
                'title' => 'PulseBuds Pro Wireless',
                'keywords' => 'earbuds,wireless,anc',
                'description' => 'Compact true wireless earbuds with adaptive transparency mode.',
                'detail' => 'IPX5 sweat resistance and pocket-sized MagSafe charging case.',
                'price' => 189.00,
                'stock' => 55,
                'min_stock' => 10,
                'discount' => 10.00,
            ],
        ];

        foreach ($items as $item) {
            Product::firstOrCreate(
                ['title' => $item['title']],
                array_merge($item, [
                    'user_id' => $admin->id,
                    'status' => true,
                ])
            );
        }
    }
}
