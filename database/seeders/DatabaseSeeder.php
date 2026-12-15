<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with restored Taigon Investments catalog and accounts.
     */
    public function run(): void
    {
        $now = now();

        $categories = [
            ['categories_name' => 'Laptops - Dell', 'image' => 'image/laptops.jpg', 'description' => 'High-performance Dell laptops for business and personal use', 'display_order' => 1, 'status' => 'active'],
            ['categories_name' => 'Laptops - HP', 'image' => 'image/laptops.jpg', 'description' => 'Reliable HP laptops with latest processors', 'display_order' => 2, 'status' => 'active'],
            ['categories_name' => 'Laptops - Lenovo', 'image' => 'image/laptops.jpg', 'description' => 'Durable Lenovo laptops for professional use', 'display_order' => 3, 'status' => 'active'],
            ['categories_name' => 'Laptops - Apple MacBook', 'image' => 'image/laptops.jpg', 'description' => 'Premium Apple MacBooks for creative professionals', 'display_order' => 4, 'status' => 'active'],
            ['categories_name' => 'Desktop Computers', 'image' => 'image/desktop.jpg', 'description' => 'Powerful desktop computers for home and office', 'display_order' => 5, 'status' => 'active'],
            ['categories_name' => 'Printers & Scanners', 'image' => 'image/printers.jpg', 'description' => 'Quality printers and scanners for all your needs', 'display_order' => 6, 'status' => 'active'],
            ['categories_name' => 'CCTV Cameras', 'image' => 'image/cctv.jpg', 'description' => 'High-definition surveillance cameras', 'display_order' => 7, 'status' => 'active'],
            ['categories_name' => 'Network Equipment', 'image' => 'image/network.jpg', 'description' => 'Networking solutions including routers, switches, and access points', 'display_order' => 8, 'status' => 'active'],
            ['categories_name' => 'Computer Spare Parts', 'image' => 'image/spares.jpg', 'description' => 'Genuine computer components and spare parts', 'display_order' => 9, 'status' => 'active'],
            ['categories_name' => 'IT Accessories', 'image' => 'image/accessories.jpg', 'description' => 'Essential computer accessories and peripherals', 'display_order' => 10, 'status' => 'active'],
        ];

        foreach ($categories as $cat) {
            DB::table('categore')->updateOrInsert(
                ['categories_name' => $cat['categories_name']],
                array_merge($cat, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        $products = [
            ['name' => 'Dell XPS 15', 'description' => '15.6" 4K OLED Display, Intel Core i7-12700H, 16GB RAM, 1TB SSD, NVIDIA RTX 3050 Ti', 'price' => 2500000.00, 'quantity' => 10, 'category' => 'Laptops - Dell', 'image' => 'images/products/laptop-dell.jpg', 'brand' => 'Dell', 'model' => 'XPS 15', 'warranty_months' => 24, 'status' => 'active'],
            ['name' => 'Dell Latitude 5420', 'description' => '14" FHD, Intel Core i5-1135G7, 8GB RAM, 256GB SSD, Windows 11 Pro', 'price' => 1200000.00, 'quantity' => 15, 'category' => 'Laptops - Dell', 'image' => 'images/products/laptop-dell.jpg', 'brand' => 'Dell', 'model' => 'Latitude 5420', 'warranty_months' => 24, 'status' => 'active'],
            ['name' => 'HP Spectre x360', 'description' => '13.5" 3K2K Touch Display, Intel Core i7-1255U, 16GB RAM, 512GB SSD', 'price' => 2200000.00, 'quantity' => 8, 'category' => 'Laptops - HP', 'image' => 'images/products/laptop-hp.jpg', 'brand' => 'HP', 'model' => 'Spectre x360', 'warranty_months' => 24, 'status' => 'active'],
            ['name' => 'HP EliteBook 840 G8', 'description' => '14" FHD, Intel Core i7-1165G7, 16GB RAM, 512GB SSD', 'price' => 1800000.00, 'quantity' => 12, 'category' => 'Laptops - HP', 'image' => 'images/products/laptop-hp.jpg', 'brand' => 'HP', 'model' => 'EliteBook 840 G8', 'warranty_months' => 24, 'status' => 'active'],
            ['name' => 'Lenovo ThinkPad X1 Carbon', 'description' => '14" WUXGA, Intel Core i7-1260P, 16GB RAM, 512GB SSD', 'price' => 2100000.00, 'quantity' => 12, 'category' => 'Laptops - Lenovo', 'image' => 'images/products/laptop-lenovo.jpg', 'brand' => 'Lenovo', 'model' => 'ThinkPad X1 Carbon', 'warranty_months' => 36, 'status' => 'active'],
            ['name' => 'Lenovo IdeaPad 3', 'description' => '15.6" FHD, AMD Ryzen 5 5500U, 8GB RAM, 256GB SSD', 'price' => 750000.00, 'quantity' => 20, 'category' => 'Laptops - Lenovo', 'image' => 'images/products/laptop-lenovo.jpg', 'brand' => 'Lenovo', 'model' => 'IdeaPad 3', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'Apple MacBook Pro 14"', 'description' => 'M2 Pro Chip, 16GB RAM, 512GB SSD, 14-inch Liquid Retina XDR', 'price' => 3200000.00, 'quantity' => 5, 'category' => 'Laptops - Apple MacBook', 'image' => 'images/products/laptop-macbook.jpg', 'brand' => 'Apple', 'model' => 'MacBook Pro 14"', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'Apple MacBook Air 13"', 'description' => 'M2 Chip, 8GB RAM, 256GB SSD, 13.6-inch Liquid Retina', 'price' => 1900000.00, 'quantity' => 8, 'category' => 'Laptops - Apple MacBook', 'image' => 'images/products/laptop-macbook.jpg', 'brand' => 'Apple', 'model' => 'MacBook Air 13"', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'Dell OptiPlex 3090 Desktop', 'description' => 'Intel Core i5-11400, 8GB RAM, 256GB SSD, Windows 11 Pro', 'price' => 850000.00, 'quantity' => 7, 'category' => 'Desktop Computers', 'image' => 'images/products/desktop-pc.jpg', 'brand' => 'Dell', 'model' => 'OptiPlex 3090', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'HP ProDesk 400 G7', 'description' => 'Intel Core i5-10500, 8GB RAM, 256GB SSD, DOS', 'price' => 650000.00, 'quantity' => 10, 'category' => 'Desktop Computers', 'image' => 'images/products/desktop-pc.jpg', 'brand' => 'HP', 'model' => 'ProDesk 400 G7', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'HP LaserJet Pro M404dn', 'description' => 'Monochrome Laser Printer, Print Speed: 40ppm, Duplex Printing', 'price' => 850000.00, 'quantity' => 15, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-laser.jpg', 'brand' => 'HP', 'model' => 'LaserJet Pro M404dn', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'HP OfficeJet Pro 9025e', 'description' => 'All-in-One Printer, Print/Copy/Scan/Fax, Auto Document Feeder', 'price' => 450000.00, 'quantity' => 10, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-laser.jpg', 'brand' => 'HP', 'model' => 'OfficeJet Pro 9025e', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'Canon imageCLASS MF445dw', 'description' => 'Monochrome All-in-One, Print/Copy/Scan/Fax, Duplex Printing', 'price' => 550000.00, 'quantity' => 8, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-laser.jpg', 'brand' => 'Canon', 'model' => 'imageCLASS MF445dw', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'Hikvision 4MP CCTV Camera', 'description' => '4MP IR Bullet Camera, 30m Night Vision, IP67 Weatherproof', 'price' => 180000.00, 'quantity' => 30, 'category' => 'CCTV Cameras', 'image' => 'images/products/cctv-camera.jpg', 'brand' => 'Hikvision', 'model' => 'DS-2CE12DFT-PIR', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'Hikvision 8MP CCTV Camera', 'description' => '8MP 4K IR Bullet Camera, 40m Night Vision, Smart Hybrid Light', 'price' => 320000.00, 'quantity' => 20, 'category' => 'CCTV Cameras', 'image' => 'images/products/cctv-camera.jpg', 'brand' => 'Hikvision', 'model' => 'DS-2CE72HFT-PIR', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'Dahua 5MP CCTV Camera', 'description' => '5MP IR Eyeball Camera, 30m Night Vision, IP67', 'price' => 220000.00, 'quantity' => 25, 'category' => 'CCTV Cameras', 'image' => 'images/products/cctv-camera.jpg', 'brand' => 'Dahua', 'model' => 'DH-HAC-HDW1500TL', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'TP-Link Gigabit Router', 'description' => 'AC1200 Wireless Dual-Band Router, 4 Gigabit Ports, VPN Support', 'price' => 120000.00, 'quantity' => 25, 'category' => 'Network Equipment', 'image' => 'images/products/network-router.jpg', 'brand' => 'TP-Link', 'model' => 'Archer C6', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'TP-Link 24-Port Switch', 'description' => '24-Port Gigabit Unmanaged Switch, Plug and Play', 'price' => 250000.00, 'quantity' => 10, 'category' => 'Network Equipment', 'image' => 'images/products/network-router.jpg', 'brand' => 'TP-Link', 'model' => 'TL-SG1024', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'Ubiquiti UniFi AP AC Pro', 'description' => 'Enterprise Wi-Fi Access Point, 2.4/5GHz, 450Mbps', 'price' => 280000.00, 'quantity' => 12, 'category' => 'Network Equipment', 'image' => 'images/products/network-router.jpg', 'brand' => 'Ubiquiti', 'model' => 'UAP-AC-Pro', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'Intel Core i7-12700K', 'description' => '12th Gen Intel Core i7-12700K, 12 Cores, Up to 5.0GHz, LGA1700', 'price' => 550000.00, 'quantity' => 20, 'category' => 'Computer Spare Parts', 'image' => 'images/products/spare-parts-cpu-ram.jpg', 'brand' => 'Intel', 'model' => 'Core i7-12700K', 'warranty_months' => 36, 'status' => 'active'],
            ['name' => 'Intel Core i5-12400', 'description' => '12th Gen Intel Core i5-12400, 6 Cores, Up to 4.4GHz, LGA1700', 'price' => 320000.00, 'quantity' => 25, 'category' => 'Computer Spare Parts', 'image' => 'images/products/spare-parts-cpu-ram.jpg', 'brand' => 'Intel', 'model' => 'Core i5-12400', 'warranty_months' => 36, 'status' => 'active'],
            ['name' => 'Kingston 16GB DDR4 RAM', 'description' => '16GB DDR4 3200MHz Desktop Memory', 'price' => 120000.00, 'quantity' => 40, 'category' => 'Computer Spare Parts', 'image' => 'images/products/spare-parts-cpu-ram.jpg', 'brand' => 'Kingston', 'model' => 'KVR32N22D8/16', 'warranty_months' => 60, 'status' => 'active'],
            ['name' => 'Samsung 1TB SSD', 'description' => 'Samsung 870 EVO 1TB SATA III Internal SSD', 'price' => 180000.00, 'quantity' => 30, 'category' => 'Computer Spare Parts', 'image' => 'images/products/spare-parts-cpu-ram.jpg', 'brand' => 'Samsung', 'model' => '870 EVO', 'warranty_months' => 60, 'status' => 'active'],
            ['name' => 'Logitech MX Master 3S Mouse', 'description' => 'Wireless Mouse, 8K DPI, Silent Clicks, USB-C Charging', 'price' => 95000.00, 'quantity' => 18, 'category' => 'IT Accessories', 'image' => 'images/products/accessory-peripherals.jpg', 'brand' => 'Logitech', 'model' => 'MX Master 3S', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'Logitech K380 Keyboard', 'description' => 'Multi-Device Bluetooth Keyboard, Compact Design', 'price' => 45000.00, 'quantity' => 25, 'category' => 'IT Accessories', 'image' => 'images/products/accessory-peripherals.jpg', 'brand' => 'Logitech', 'model' => 'K380', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'Dell 27" Monitor', 'description' => '27" FHD IPS Monitor, 75Hz, HDMI, VGA, DP', 'price' => 350000.00, 'quantity' => 15, 'category' => 'IT Accessories', 'image' => 'images/products/accessory-monitor.jpg', 'brand' => 'Dell', 'model' => 'S2721H', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'HP 24" Monitor', 'description' => '24" FHD IPS Monitor, 60Hz, HDMI, VGA', 'price' => 250000.00, 'quantity' => 20, 'category' => 'IT Accessories', 'image' => 'images/products/accessory-monitor.jpg', 'brand' => 'HP', 'model' => 'M24f', 'warranty_months' => 12, 'status' => 'active'],
            ['name' => 'HP LaserJet Power Supply Board', 'description' => 'Original power supply board for HP LaserJet printers. High-quality replacement part.', 'price' => 85000.00, 'quantity' => 15, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-parts.jpg', 'brand' => 'HP', 'model' => 'RM2-7642-000', 'warranty_months' => 6, 'status' => 'active'],
            ['name' => 'HP LaserJet M426 ADF Cable', 'description' => '10 PIN 46CM ADF cable for HP LaserJet M426 series printers. Essential for document feeder function.', 'price' => 35000.00, 'quantity' => 20, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-parts.jpg', 'brand' => 'HP', 'model' => 'M426', 'warranty_months' => 6, 'status' => 'active'],
            ['name' => 'Canon iR ADV ADF Pickup Roller', 'description' => 'ADF Pickup Roller compatible with Canon iR ADV 4525/4535/4545/4551/4725/4735/4745/4751. Part No: FM1-D470-010', 'price' => 45000.00, 'quantity' => 25, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-parts.jpg', 'brand' => 'Canon', 'model' => 'iR ADV Series', 'warranty_months' => 6, 'status' => 'active'],
            ['name' => 'Fujitsu Scanner Roller Set', 'description' => 'Scanner Roller Set compatible with Fujitsu Fi-7160, Fi-7140, Fi-7240, Fi-7180, Fi-7260, Fi-7280, Fi-7300NX. Part No: PA03670-0001', 'price' => 55000.00, 'quantity' => 12, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-parts.jpg', 'brand' => 'Fujitsu', 'model' => 'Fi Series', 'warranty_months' => 6, 'status' => 'active'],
            ['name' => 'Photocopier Spare Parts Kit', 'description' => 'Complete set of high-quality photocopier spare parts. Includes various components for printer maintenance.', 'price' => 125000.00, 'quantity' => 10, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-parts.jpg', 'brand' => 'Generic', 'model' => 'Various', 'warranty_months' => 6, 'status' => 'active'],
            ['name' => 'HP M477/479/452 Pressure Roller', 'description' => 'High-quality pressure roller compatible with HP M477, M479, M452 series printers. Essential for paper feeding and print quality.', 'price' => 38000.00, 'quantity' => 30, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-parts.jpg', 'brand' => 'HP', 'model' => 'M477/M479/M452', 'warranty_months' => 6, 'status' => 'active'],
            ['name' => 'Ricoh Pickup Roller Set', 'description' => 'Pickup Roller Set compatible with Ricoh MP2554SP, MP C3054, MP C3554, MP C4054, MP C5504, MP C2003. Part No: AF03-0094, AF03-1094', 'price' => 48000.00, 'quantity' => 18, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-parts.jpg', 'brand' => 'Ricoh', 'model' => 'MP Series', 'warranty_months' => 6, 'status' => 'active'],
            ['name' => 'Printer Drums Chips Set', 'description' => 'Compatible drum chips for multiple brands including Konica, Canon, and HP M580', 'price' => 25000.00, 'quantity' => 50, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-parts.jpg', 'brand' => 'Multi-Brand', 'model' => 'Various', 'warranty_months' => 6, 'status' => 'active'],
        ];

        foreach ($products as $prod) {
            DB::table('products')->updateOrInsert(
                ['name' => $prod['name']],
                array_merge($prod, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        $hasFullName = Schema::hasColumn('users', 'full_name');
        $hasEmail = Schema::hasColumn('users', 'email');

        $customerData = [
            'username' => 'dickson',
            'phone' => '766686921',
            'address' => 'Arusha, Tanzania',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ];

        if ($hasFullName) {
            $customerData['full_name'] = 'Dickson';
        }
        if ($hasEmail) {
            $customerData['email'] = 'dickson@taigoninvestment.co.tz';
        }

        DB::table('users')->updateOrInsert(
            ['username' => 'dickson'],
            $customerData
        );
    }
}
