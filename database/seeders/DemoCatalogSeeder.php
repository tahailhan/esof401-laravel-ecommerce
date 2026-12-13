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
            ['parent_id' => 0, 'keywords' => 'laptop,ultrabook,dev', 'description' => 'High-performance developer and everyday laptops', 'status' => true]
        );
        $smartphones = Category::firstOrCreate(
            ['title' => 'Smartphones'],
            ['parent_id' => 0, 'keywords' => 'phone,mobile,5g', 'description' => 'Flagship 5G smartphones and OLED devices', 'status' => true]
        );
        $audio = Category::firstOrCreate(
            ['title' => 'Audio'],
            ['parent_id' => 0, 'keywords' => 'headphones,anc,audio', 'description' => 'Studio-grade wireless headphones and earbuds', 'status' => true]
        );
        $accessories = Category::firstOrCreate(
            ['title' => 'Monitors & Gear'],
            ['parent_id' => 0, 'keywords' => 'monitor,4k,keyboard,desk', 'description' => '4K displays and mechanical peripherals for workstations', 'status' => true]
        );

        $items = [
            [
                'category_id' => $laptops->id,
                'title' => 'ProBook 14 Developer Edition',
                'keywords' => 'laptop,probook,14-inch,developer,32gb',
                'description' => '14-inch anodized aluminum laptop with 32GB unified memory, 1TB NVMe SSD, and 120Hz matte display.',
                'detail' => 'Engineered for Docker workloads, local Kubernetes clusters, and long coding sessions. Features dual Thunderbolt 4 ports, Wi-Fi 7, and 18-hour battery life.',
                'image' => 'assets/img/products/probook-14.jpg',
                'price' => 1599.00,
                'stock' => 18,
                'min_stock' => 3,
                'discount' => 100.00,
            ],
            [
                'category_id' => $laptops->id,
                'title' => 'UltraSlim Air M-Series 13',
                'keywords' => 'laptop,ultraslim,portable,fanless',
                'description' => 'Featherlight 1.1 kg fanless ultrabook in space gray with all-day battery and liquid retina display.',
                'detail' => 'Zero fan noise under everyday workloads, 16GB RAM, 512GB SSD, backlit tactile keyboard, and 1080p studio webcam for remote engineering teams.',
                'image' => 'assets/img/products/ultraslim-air-13.jpg',
                'price' => 1249.00,
                'stock' => 24,
                'min_stock' => 5,
                'discount' => 50.00,
            ],
            [
                'category_id' => $smartphones->id,
                'title' => 'PixelWave 9 Pro 5G',
                'keywords' => 'smartphone,5g,camera,oled,titanium',
                'description' => 'Flagship titanium smartphone featuring a 6.7-inch 120Hz LTPO OLED screen and triple pro camera visor.',
                'detail' => '256GB UFS 4.0 storage, 50MP main + 48MP 5x telephoto optical zoom, IP68 water resistance, and 45W fast wired charging.',
                'image' => 'assets/img/products/pixelwave-9-pro.jpg',
                'price' => 949.00,
                'stock' => 32,
                'min_stock' => 5,
                'discount' => 50.00,
            ],
            [
                'category_id' => $smartphones->id,
                'title' => 'NovaPhone S25 Compact',
                'keywords' => 'smartphone,compact,oled,5g',
                'description' => 'One-hand friendly 6.1-inch midnight-blue smartphone with dual optical lenses and wireless charging.',
                'detail' => '128GB storage, dual eSIM + 5G support, Gorilla Glass Armor front, and 4700mAh high-density battery.',
                'image' => 'assets/img/products/novaphone-s25.jpg',
                'price' => 749.00,
                'stock' => 4,
                'min_stock' => 5,
                'discount' => 40.00,
            ],
            [
                'category_id' => $audio->id,
                'title' => 'StudioQuiet ANC Headphones',
                'keywords' => 'headphones,anc,bluetooth,wireless',
                'description' => 'Adaptive active noise-cancelling over-ear headphones with 40-hour playback and memory foam earcups.',
                'detail' => 'Custom 40mm beryllium drivers, multipoint Bluetooth 5.3 for instant laptop-to-phone switching, USB-C lossless audio, and foldable travel case.',
                'image' => 'assets/img/products/studioquiet-anc.jpg',
                'price' => 329.00,
                'stock' => 40,
                'min_stock' => 5,
                'discount' => 30.00,
            ],
            [
                'category_id' => $audio->id,
                'title' => 'PulseBuds Pro Wireless',
                'keywords' => 'earbuds,wireless,anc,magsafe',
                'description' => 'True wireless earbuds with studio transparency mode, spatial audio, and pocket magnetic charging case.',
                'detail' => 'IPX5 sweat and rain resistance, 8 hours per charge (32 hours with case), low-latency mode, and beamforming voice microphones.',
                'image' => 'assets/img/products/pulsebuds-pro.jpg',
                'price' => 199.00,
                'stock' => 55,
                'min_stock' => 10,
                'discount' => 10.00,
            ],
            [
                'category_id' => $accessories->id,
                'title' => 'UltraView 27" 4K USB-C Monitor',
                'keywords' => 'monitor,4k,usbc,display,ips',
                'description' => 'Frameless 27-inch 4K UHD IPS workstation monitor with single-cable 96W USB-C power delivery.',
                'detail' => 'Factory-calibrated 99% sRGB / 95% DCI-P3 accuracy, height-and-pivot ergonomic aluminum stand, built-in 4-port USB hub, and anti-glare coating.',
                'image' => 'assets/img/products/ultraview-4k.jpg',
                'price' => 599.00,
                'stock' => 12,
                'min_stock' => 3,
                'discount' => 70.00,
            ],
            [
                'category_id' => $accessories->id,
                'title' => 'KeyForge 75 Mechanical Keyboard',
                'keywords' => 'keyboard,mechanical,wireless,aluminum',
                'description' => 'CNC-machined 75% aluminum wireless mechanical keyboard with hot-swappable tactile switches and rotary dial.',
                'detail' => 'Gasket-mounted acoustic dampening, PBT double-shot keycaps, tri-mode connectivity (2.4GHz, Bluetooth 5.3, USB-C), and QMK/VIA programmable layout.',
                'image' => 'assets/img/products/keyforge-mech.jpg',
                'price' => 189.00,
                'stock' => 27,
                'min_stock' => 5,
                'discount' => 20.00,
            ],
        ];

        foreach ($items as $item) {
            Product::updateOrCreate(
                ['title' => $item['title']],
                array_merge($item, [
                    'user_id' => $admin->id,
                    'status' => true,
                ])
            );
        }
    }
}
