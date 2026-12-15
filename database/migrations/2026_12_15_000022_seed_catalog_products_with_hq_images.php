<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $now = now();

        $categories = [
            ['categories_name' => 'Laptops - Dell', 'image' => 'images/products/laptop-dell.jpg', 'description' => 'High-performance Dell laptops for business and personal use', 'display_order' => 1, 'status' => 'active'],
            ['categories_name' => 'Laptops - HP', 'image' => 'images/products/laptop-hp.jpg', 'description' => 'Reliable HP laptops with latest processors', 'display_order' => 2, 'status' => 'active'],
            ['categories_name' => 'Laptops - Lenovo', 'image' => 'images/products/laptop-lenovo.jpg', 'description' => 'Durable Lenovo laptops for professional use', 'display_order' => 3, 'status' => 'active'],
            ['categories_name' => 'Laptops - Apple MacBook', 'image' => 'images/products/laptop-macbook.jpg', 'description' => 'Premium Apple MacBooks for creative professionals', 'display_order' => 4, 'status' => 'active'],
            ['categories_name' => 'Desktop Computers', 'image' => 'images/products/desktop-pc.jpg', 'description' => 'Powerful desktop computers for home and office', 'display_order' => 5, 'status' => 'active'],
            ['categories_name' => 'Printers & Scanners', 'image' => 'images/products/printer-laser.jpg', 'description' => 'Quality printers and scanners for all your needs', 'display_order' => 6, 'status' => 'active'],
            ['categories_name' => 'CCTV Cameras', 'image' => 'images/products/cctv-camera.jpg', 'description' => 'High-definition surveillance cameras', 'display_order' => 7, 'status' => 'active'],
            ['categories_name' => 'Network Equipment', 'image' => 'images/products/network-router.jpg', 'description' => 'Networking solutions including routers, switches, and access points', 'display_order' => 8, 'status' => 'active'],
            ['categories_name' => 'Computer Spare Parts', 'image' => 'images/products/spare-parts-cpu-ram.jpg', 'description' => 'Genuine computer components and spare parts', 'display_order' => 9, 'status' => 'active'],
            ['categories_name' => 'IT Accessories', 'image' => 'images/products/accessory-monitor.jpg', 'description' => 'Essential computer accessories and peripherals', 'display_order' => 10, 'status' => 'active'],
        ];

        foreach ($categories as $cat) {
            DB::table('categore')->updateOrInsert(
                ['categories_name' => $cat['categories_name']],
                array_merge($cat, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        $hasSlug = Schema::hasColumn('products', 'slug');
        $hasSku = Schema::hasColumn('products', 'sku');
        $hasFeatured = Schema::hasColumn('products', 'is_featured');
        $hasNewArrival = Schema::hasColumn('products', 'is_new_arrival');

        $catalog = [
            ['name' => 'Dell XPS 15', 'description' => '15.6" 4K OLED Display, Intel Core i7-12700H, 16GB RAM, 1TB SSD, NVIDIA RTX 3050 Ti', 'price' => 2500000.00, 'quantity' => 10, 'category' => 'Laptops - Dell', 'image' => 'images/products/laptop-dell.jpg', 'brand' => 'Dell', 'model' => 'XPS 15', 'warranty_months' => 24, 'featured' => true, 'new' => true, 'specs' => [['Processor', 'Intel Core i7-12700H (12th Gen)'], ['RAM', '16GB DDR5'], ['SSD', '1TB NVMe PCIe'], ['GPU', 'NVIDIA RTX 3050 Ti 4GB'], ['Screen Size', '15.6" 4K OLED']]],
            ['name' => 'Dell Latitude 5420', 'description' => '14" FHD, Intel Core i5-1135G7, 8GB RAM, 256GB SSD, Windows 11 Pro', 'price' => 1200000.00, 'quantity' => 15, 'category' => 'Laptops - Dell', 'image' => 'images/products/laptop-dell.jpg', 'brand' => 'Dell', 'model' => 'Latitude 5420', 'warranty_months' => 24, 'featured' => false, 'new' => false, 'specs' => [['Processor', 'Intel Core i5-1135G7'], ['RAM', '8GB DDR4'], ['SSD', '256GB NVMe'], ['Screen Size', '14" Full HD'], ['Operating System', 'Windows 11 Pro']]],
            ['name' => 'HP Spectre x360', 'description' => '13.5" 3K2K Touch Display, Intel Core i7-1255U, 16GB RAM, 512GB SSD', 'price' => 2200000.00, 'quantity' => 8, 'category' => 'Laptops - HP', 'image' => 'images/products/laptop-hp.jpg', 'brand' => 'HP', 'model' => 'Spectre x360', 'warranty_months' => 24, 'featured' => true, 'new' => true, 'specs' => [['Processor', 'Intel Core i7-1255U'], ['RAM', '16GB LPDDR4x'], ['SSD', '512GB NVMe'], ['Screen Size', '13.5" 3K2K Touch']]],
            ['name' => 'HP EliteBook 840 G8', 'description' => '14" FHD, Intel Core i7-1165G7, 16GB RAM, 512GB SSD', 'price' => 1800000.00, 'quantity' => 12, 'category' => 'Laptops - HP', 'image' => 'images/products/laptop-hp.jpg', 'brand' => 'HP', 'model' => 'EliteBook 840 G8', 'warranty_months' => 24, 'featured' => true, 'new' => false, 'specs' => [['Processor', 'Intel Core i7-1165G7'], ['RAM', '16GB DDR4'], ['SSD', '512GB NVMe'], ['Screen Size', '14" Full HD IPS']]],
            ['name' => 'Lenovo ThinkPad X1 Carbon', 'description' => '14" WUXGA, Intel Core i7-1260P, 16GB RAM, 512GB SSD', 'price' => 2100000.00, 'quantity' => 12, 'category' => 'Laptops - Lenovo', 'image' => 'images/products/laptop-lenovo.jpg', 'brand' => 'Lenovo', 'model' => 'ThinkPad X1 Carbon', 'warranty_months' => 36, 'featured' => true, 'new' => true, 'specs' => [['Processor', 'Intel Core i7-1260P'], ['RAM', '16GB LPDDR5'], ['SSD', '512GB Gen4 NVMe'], ['Screen Size', '14" WUXGA Anti-Glare']]],
            ['name' => 'Lenovo IdeaPad 3', 'description' => '15.6" FHD, AMD Ryzen 5 5500U, 8GB RAM, 256GB SSD', 'price' => 750000.00, 'quantity' => 20, 'category' => 'Laptops - Lenovo', 'image' => 'images/products/laptop-lenovo.jpg', 'brand' => 'Lenovo', 'model' => 'IdeaPad 3', 'warranty_months' => 12, 'featured' => false, 'new' => false, 'specs' => [['Processor', 'AMD Ryzen 5 5500U'], ['RAM', '8GB DDR4'], ['SSD', '256GB NVMe'], ['Screen Size', '15.6" Full HD']]],
            ['name' => 'Apple MacBook Pro 14"', 'description' => 'M2 Pro Chip, 16GB RAM, 512GB SSD, 14-inch Liquid Retina XDR', 'price' => 3200000.00, 'quantity' => 5, 'category' => 'Laptops - Apple MacBook', 'image' => 'images/products/laptop-macbook.jpg', 'brand' => 'Apple', 'model' => 'MacBook Pro 14"', 'warranty_months' => 12, 'featured' => true, 'new' => true, 'specs' => [['Processor', 'Apple M2 Pro'], ['RAM', '16GB Unified'], ['SSD', '512GB NVMe'], ['Screen Size', '14.2" Liquid Retina XDR']]],
            ['name' => 'Apple MacBook Air 13"', 'description' => 'M2 Chip, 8GB RAM, 256GB SSD, 13.6-inch Liquid Retina', 'price' => 1900000.00, 'quantity' => 8, 'category' => 'Laptops - Apple MacBook', 'image' => 'images/products/laptop-macbook.jpg', 'brand' => 'Apple', 'model' => 'MacBook Air 13"', 'warranty_months' => 12, 'featured' => false, 'new' => true, 'specs' => [['Processor', 'Apple M2'], ['RAM', '8GB Unified'], ['SSD', '256GB SSD'], ['Screen Size', '13.6" Liquid Retina']]],
            ['name' => 'Dell OptiPlex 3090 Desktop', 'description' => 'Intel Core i5-11400, 8GB RAM, 256GB SSD, Windows 11 Pro', 'price' => 850000.00, 'quantity' => 7, 'category' => 'Desktop Computers', 'image' => 'images/products/desktop-pc.jpg', 'brand' => 'Dell', 'model' => 'OptiPlex 3090', 'warranty_months' => 12, 'featured' => false, 'new' => false, 'specs' => [['Processor', 'Intel Core i5-11400'], ['RAM', '8GB DDR4'], ['SSD', '256GB NVMe'], ['Operating System', 'Windows 11 Pro']]],
            ['name' => 'HP ProDesk 400 G7', 'description' => 'Intel Core i5-10500, 8GB RAM, 256GB SSD, Business Desktop Tower', 'price' => 650000.00, 'quantity' => 10, 'category' => 'Desktop Computers', 'image' => 'images/products/desktop-pc.jpg', 'brand' => 'HP', 'model' => 'ProDesk 400 G7', 'warranty_months' => 12, 'featured' => false, 'new' => false, 'specs' => [['Processor', 'Intel Core i5-10500'], ['RAM', '8GB DDR4'], ['SSD', '256GB SSD']]],
            ['name' => 'HP LaserJet Pro M404dn', 'description' => 'Monochrome Laser Printer, Print Speed: 40ppm, Duplex Printing', 'price' => 850000.00, 'quantity' => 15, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-laser.jpg', 'brand' => 'HP', 'model' => 'LaserJet Pro M404dn', 'warranty_months' => 12, 'featured' => true, 'new' => false, 'specs' => [['Printing Technology', 'Monochrome Laser'], ['Speed', '40 ppm'], ['Resolution', '1200 x 1200 dpi'], ['Connectivity', 'USB 2.0, Gigabit Ethernet']]],
            ['name' => 'HP OfficeJet Pro 9025e', 'description' => 'All-in-One Printer, Print/Copy/Scan/Fax, Auto Document Feeder', 'price' => 450000.00, 'quantity' => 10, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-laser.jpg', 'brand' => 'HP', 'model' => 'OfficeJet Pro 9025e', 'warranty_months' => 12, 'featured' => false, 'new' => true, 'specs' => [['Printing Technology', 'Thermal Inkjet'], ['Speed', '24 ppm Black'], ['Connectivity', 'Wi-Fi, Ethernet, USB']]],
            ['name' => 'Canon imageCLASS MF445dw', 'description' => 'Monochrome All-in-One, Print/Copy/Scan/Fax, Duplex Printing', 'price' => 550000.00, 'quantity' => 8, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-laser.jpg', 'brand' => 'Canon', 'model' => 'imageCLASS MF445dw', 'warranty_months' => 12, 'featured' => false, 'new' => false, 'specs' => [['Printing Technology', 'Monochrome Laser'], ['Speed', '40 ppm'], ['Connectivity', 'Wi-Fi, LAN, USB']]],
            ['name' => 'Hikvision 4MP CCTV Camera', 'description' => '4MP IR Bullet Camera, 30m Night Vision, IP67 Weatherproof', 'price' => 180000.00, 'quantity' => 30, 'category' => 'CCTV Cameras', 'image' => 'images/products/cctv-camera.jpg', 'brand' => 'Hikvision', 'model' => 'DS-2CE12DFT-PIR', 'warranty_months' => 12, 'featured' => true, 'new' => false, 'specs' => [['Resolution', '4MP (2560 x 1440)'], ['Night Vision', '30m Infrared'], ['Weather Resistance', 'IP67']]],
            ['name' => 'Hikvision 8MP CCTV Camera', 'description' => '8MP 4K IR Bullet Camera, 40m Night Vision, Smart Hybrid Light', 'price' => 320000.00, 'quantity' => 20, 'category' => 'CCTV Cameras', 'image' => 'images/products/cctv-camera.jpg', 'brand' => 'Hikvision', 'model' => 'DS-2CE72HFT-PIR', 'warranty_months' => 12, 'featured' => false, 'new' => true, 'specs' => [['Resolution', '8MP 4K UHD'], ['Night Vision', '40m Smart IR'], ['Weather Resistance', 'IP67']]],
            ['name' => 'Dahua 5MP CCTV Camera', 'description' => '5MP IR Eyeball Camera, 30m Night Vision, IP67', 'price' => 220000.00, 'quantity' => 25, 'category' => 'CCTV Cameras', 'image' => 'images/products/cctv-camera.jpg', 'brand' => 'Dahua', 'model' => 'DH-HAC-HDW1500TL', 'warranty_months' => 12, 'featured' => false, 'new' => false, 'specs' => [['Resolution', '5MP Starlight'], ['Night Vision', '30m Smart IR'], ['Weather Resistance', 'IP67']]],
            ['name' => 'TP-Link Gigabit Router', 'description' => 'AC1200 Wireless Dual-Band Router, 4 Gigabit Ports, VPN Support', 'price' => 120000.00, 'quantity' => 25, 'category' => 'Network Equipment', 'image' => 'images/products/network-router.jpg', 'brand' => 'TP-Link', 'model' => 'Archer C6', 'warranty_months' => 12, 'featured' => false, 'new' => false, 'specs' => [['Wi-Fi Standard', '802.11ac Wave 2 (AC1200)'], ['Frequency', '2.4GHz & 5GHz Dual-Band'], ['Ports', '4x Gigabit LAN, 1x WAN']]],
            ['name' => 'TP-Link 24-Port Switch', 'description' => '24-Port Gigabit Unmanaged Switch, Plug and Play', 'price' => 250000.00, 'quantity' => 10, 'category' => 'Network Equipment', 'image' => 'images/products/network-router.jpg', 'brand' => 'TP-Link', 'model' => 'TL-SG1024', 'warranty_months' => 12, 'featured' => false, 'new' => false, 'specs' => [['Ports', '24x 10/100/1000Mbps RJ45'], ['Throughput', '48Gbps Switching Capacity']]],
            ['name' => 'Ubiquiti UniFi AP AC Pro', 'description' => 'Enterprise Wi-Fi Access Point, 2.4/5GHz, 450Mbps', 'price' => 280000.00, 'quantity' => 12, 'category' => 'Network Equipment', 'image' => 'images/products/network-router.jpg', 'brand' => 'Ubiquiti', 'model' => 'UAP-AC-Pro', 'warranty_months' => 12, 'featured' => true, 'new' => true, 'specs' => [['Wi-Fi Standard', '802.11ac Dual-Band Enterprise'], ['Throughput', 'Up to 1750Mbps Aggregate'], ['Ports', '2x Gigabit Ethernet (PoE)']]],
            ['name' => 'Intel Core i7-12700K', 'description' => '12th Gen Intel Core i7-12700K, 12 Cores, Up to 5.0GHz, LGA1700', 'price' => 550000.00, 'quantity' => 20, 'category' => 'Computer Spare Parts', 'image' => 'images/products/spare-parts-cpu-ram.jpg', 'brand' => 'Intel', 'model' => 'Core i7-12700K', 'warranty_months' => 36, 'featured' => false, 'new' => false, 'specs' => []],
            ['name' => 'Intel Core i5-12400', 'description' => '12th Gen Intel Core i5-12400, 6 Cores, Up to 4.4GHz, LGA1700', 'price' => 320000.00, 'quantity' => 25, 'category' => 'Computer Spare Parts', 'image' => 'images/products/spare-parts-cpu-ram.jpg', 'brand' => 'Intel', 'model' => 'Core i5-12400', 'warranty_months' => 36, 'featured' => false, 'new' => false, 'specs' => []],
            ['name' => 'Kingston 16GB DDR4 RAM', 'description' => '16GB DDR4 3200MHz Desktop Memory', 'price' => 120000.00, 'quantity' => 40, 'category' => 'Computer Spare Parts', 'image' => 'images/products/spare-parts-cpu-ram.jpg', 'brand' => 'Kingston', 'model' => 'KVR32N22D8/16', 'warranty_months' => 60, 'featured' => false, 'new' => false, 'specs' => []],
            ['name' => 'Samsung 1TB SSD', 'description' => 'Samsung 870 EVO 1TB SATA III Internal SSD', 'price' => 180000.00, 'quantity' => 30, 'category' => 'Computer Spare Parts', 'image' => 'images/products/spare-parts-cpu-ram.jpg', 'brand' => 'Samsung', 'model' => '870 EVO', 'warranty_months' => 60, 'featured' => true, 'new' => false, 'specs' => []],
            ['name' => 'Logitech MX Master 3S Mouse', 'description' => 'Wireless Mouse, 8K DPI, Silent Clicks, USB-C Charging', 'price' => 95000.00, 'quantity' => 18, 'category' => 'IT Accessories', 'image' => 'images/products/accessory-peripherals.jpg', 'brand' => 'Logitech', 'model' => 'MX Master 3S', 'warranty_months' => 12, 'featured' => false, 'new' => true, 'specs' => []],
            ['name' => 'Logitech K380 Keyboard', 'description' => 'Multi-Device Bluetooth Keyboard, Compact Design', 'price' => 45000.00, 'quantity' => 25, 'category' => 'IT Accessories', 'image' => 'images/products/accessory-peripherals.jpg', 'brand' => 'Logitech', 'model' => 'K380', 'warranty_months' => 12, 'featured' => false, 'new' => false, 'specs' => []],
            ['name' => 'Dell 27" Monitor', 'description' => '27" FHD IPS Monitor, 75Hz, HDMI, VGA, DP', 'price' => 350000.00, 'quantity' => 15, 'category' => 'IT Accessories', 'image' => 'images/products/accessory-monitor.jpg', 'brand' => 'Dell', 'model' => 'S2721H', 'warranty_months' => 12, 'featured' => true, 'new' => false, 'specs' => []],
            ['name' => 'HP 24" Monitor', 'description' => '24" FHD IPS Monitor, 60Hz, HDMI, VGA', 'price' => 250000.00, 'quantity' => 20, 'category' => 'IT Accessories', 'image' => 'images/products/accessory-monitor.jpg', 'brand' => 'HP', 'model' => 'M24f', 'warranty_months' => 12, 'featured' => false, 'new' => false, 'specs' => []],
            ['name' => 'HP LaserJet Power Supply Board', 'description' => 'Original power supply board for HP LaserJet printers. High-quality replacement part.', 'price' => 85000.00, 'quantity' => 15, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-parts.jpg', 'brand' => 'HP', 'model' => 'RM2-7642-000', 'warranty_months' => 6, 'featured' => false, 'new' => false, 'specs' => []],
            ['name' => 'HP LaserJet M426 ADF Cable', 'description' => '10 PIN 46CM ADF cable for HP LaserJet M426 series printers. Essential for document feeder function.', 'price' => 35000.00, 'quantity' => 20, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-parts.jpg', 'brand' => 'HP', 'model' => 'M426', 'warranty_months' => 6, 'featured' => false, 'new' => false, 'specs' => []],
            ['name' => 'Canon iR ADV ADF Pickup Roller', 'description' => 'ADF Pickup Roller compatible with Canon iR ADV 4525/4535/4545/4551/4725/4735/4745/4751. Part No: FM1-D470-010', 'price' => 45000.00, 'quantity' => 25, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-parts.jpg', 'brand' => 'Canon', 'model' => 'iR ADV Series', 'warranty_months' => 6, 'featured' => false, 'new' => false, 'specs' => []],
            ['name' => 'Fujitsu Scanner Roller Set', 'description' => 'Scanner Roller Set compatible with Fujitsu Fi-7160, Fi-7140, Fi-7240, Fi-7180, Fi-7260, Fi-7280, Fi-7300NX. Part No: PA03670-0001', 'price' => 55000.00, 'quantity' => 12, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-parts.jpg', 'brand' => 'Fujitsu', 'model' => 'Fi Series', 'warranty_months' => 6, 'featured' => false, 'new' => false, 'specs' => []],
            ['name' => 'Photocopier Spare Parts Kit', 'description' => 'Complete set of high-quality photocopier spare parts. Includes various components for printer maintenance.', 'price' => 125000.00, 'quantity' => 10, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-parts.jpg', 'brand' => 'Generic', 'model' => 'Various', 'warranty_months' => 6, 'featured' => false, 'new' => false, 'specs' => []],
            ['name' => 'HP M477/479/452 Pressure Roller', 'description' => 'High-quality pressure roller compatible with HP M477, M479, M452 series printers. Essential for paper feeding and print quality.', 'price' => 38000.00, 'quantity' => 30, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-parts.jpg', 'brand' => 'HP', 'model' => 'M477/M479/M452', 'warranty_months' => 6, 'featured' => false, 'new' => false, 'specs' => []],
            ['name' => 'Ricoh Pickup Roller Set', 'description' => 'Pickup Roller Set compatible with Ricoh MP2554SP, MP C3054, MP C3554, MP C4054, MP C5504, MP C2003. Part No: AF03-0094, AF03-1094', 'price' => 48000.00, 'quantity' => 18, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-parts.jpg', 'brand' => 'Ricoh', 'model' => 'MP Series', 'warranty_months' => 6, 'featured' => false, 'new' => false, 'specs' => []],
            ['name' => 'Printer Drums Chips Set', 'description' => 'Compatible drum chips for multiple brands including Konica, Canon, and HP M580', 'price' => 25000.00, 'quantity' => 50, 'category' => 'Printers & Scanners', 'image' => 'images/products/printer-parts.jpg', 'brand' => 'Multi-Brand', 'model' => 'Various', 'warranty_months' => 6, 'featured' => false, 'new' => false, 'specs' => []],
        ];

        $resolveHqImage = function (string $name, string $category): string {
            $needle = Str::lower($name . ' ' . $category);
            if (Str::contains($needle, ['macbook', 'apple'])) {
                return 'images/products/laptop-macbook.jpg';
            }
            if (Str::contains($needle, ['lenovo', 'thinkpad', 'ideapad'])) {
                return 'images/products/laptop-lenovo.jpg';
            }
            if (Str::contains($needle, ['hp']) && Str::contains($needle, ['laptop', 'spectre', 'elitebook', 'probook', 'pavilion'])) {
                return 'images/products/laptop-hp.jpg';
            }
            if (Str::contains($needle, ['laptop', 'dell', 'xps', 'latitude'])) {
                return 'images/products/laptop-dell.jpg';
            }
            if (Str::contains($needle, ['desktop', 'optiplex', 'prodesk', 'workstation', 'server'])) {
                return 'images/products/desktop-pc.jpg';
            }
            if (Str::contains($needle, ['roller', 'cable', 'chip', 'power supply', 'fuser', 'photocopier spare'])) {
                return 'images/products/printer-parts.jpg';
            }
            if (Str::contains($needle, ['printer', 'scanner', 'laserjet', 'officejet', 'imageclass', 'canon', 'ricoh'])) {
                return 'images/products/printer-laser.jpg';
            }
            if (Str::contains($needle, ['cctv', 'camera', 'hikvision', 'dahua', 'surveillance'])) {
                return 'images/products/cctv-camera.jpg';
            }
            if (Str::contains($needle, ['router', 'switch', 'wifi', 'wi-fi', 'ubiquiti', 'unifi', 'network', 'tp-link', 'mikrotik'])) {
                return 'images/products/network-router.jpg';
            }
            if (Str::contains($needle, ['monitor', 'display', 'screen'])) {
                return 'images/products/accessory-monitor.jpg';
            }
            if (Str::contains($needle, ['mouse', 'keyboard', 'accessor'])) {
                return 'images/products/accessory-peripherals.jpg';
            }
            return 'images/products/spare-parts-cpu-ram.jpg';
        };

        foreach ($catalog as $idx => $item) {
            $existing = DB::table('products')->where('name', $item['name'])->first();
            $slug = Str::slug($item['name']) . '-' . ($idx + 1);

            if (!$existing) {
                $row = [
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'category' => $item['category'],
                    'image' => $item['image'],
                    'brand' => $item['brand'],
                    'model' => $item['model'],
                    'warranty_months' => $item['warranty_months'],
                    'status' => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                if ($hasSlug) {
                    $row['slug'] = Str::slug($item['name']);
                    if (DB::table('products')->where('slug', $row['slug'])->exists()) {
                        $row['slug'] = $slug;
                    }
                }
                if ($hasSku) {
                    $sku = 'TGN-' . strtoupper(Str::slug($item['brand'] ?: 'GEN', '')) . '-' . str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT);
                    $row['sku'] = DB::table('products')->where('sku', $sku)->exists() ? $sku . '-' . ($idx + 10) : $sku;
                }
                if ($hasFeatured) {
                    $row['is_featured'] = $item['featured'];
                }
                if ($hasNewArrival) {
                    $row['is_new_arrival'] = $item['new'];
                }

                $productId = DB::table('products')->insertGetId($row);
            } else {
                $productId = $existing->id;
                $updates = ['updated_at' => $now];
                $currentImage = ltrim((string) $existing->image, '/');
                $missingStorageFile = $currentImage === ''
                    || (str_starts_with($currentImage, 'storage/') && !file_exists(public_path($currentImage)));

                if ($missingStorageFile) {
                    $updates['image'] = $item['image'];
                }
                if ($hasSlug && empty($existing->slug)) {
                    $candidate = Str::slug($item['name']);
                    $updates['slug'] = DB::table('products')->where('slug', $candidate)->where('id', '!=', $productId)->exists()
                        ? $slug
                        : $candidate;
                }
                if ($hasFeatured && $item['featured']) {
                    $updates['is_featured'] = true;
                }
                DB::table('products')->where('id', $productId)->update($updates);
            }

            if (Schema::hasTable('product_specifications') && !empty($item['specs'])) {
                $hasSpecs = DB::table('product_specifications')->where('product_id', $productId)->exists();
                if (!$hasSpecs) {
                    foreach ($item['specs'] as $sIdx => [$label, $val]) {
                        DB::table('product_specifications')->insert([
                            'product_id' => $productId,
                            'spec_key' => Str::slug($label, '_'),
                            'spec_label' => $label,
                            'spec_value' => $val,
                            'sort_order' => $sIdx + 1,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }
                }
            }
        }

        // Repair broken storage paths on any other pre-existing products in Neon
        $otherProducts = DB::table('products')->get(['id', 'name', 'category', 'image']);
        foreach ($otherProducts as $p) {
            $img = ltrim((string) $p->image, '/');
            $needsRepair = $img === '' || (str_starts_with($img, 'storage/') && !file_exists(public_path($img)));
            if ($needsRepair) {
                DB::table('products')->where('id', $p->id)->update([
                    'image' => $resolveHqImage((string) $p->name, (string) $p->category),
                    'updated_at' => $now,
                ]);
            }
        }

        // Guarantee EVERY category in `categore` has at least one active demo product
        $allCategories = DB::table('categore')->get(['id', 'categories_name']);
        foreach ($allCategories as $cat) {
            $hasProduct = DB::table('products')->where('category', $cat->categories_name)->exists();
            if (!$hasProduct) {
                $demoName = $cat->categories_name . ' Pro Edition';
                $row = [
                    'name' => $demoName,
                    'description' => "Commercial-grade {$cat->categories_name} hardware supplied and supported by Taigon Investments Arusha.",
                    'price' => 450000.00,
                    'quantity' => 12,
                    'category' => $cat->categories_name,
                    'image' => $resolveHqImage($cat->categories_name, $cat->categories_name),
                    'brand' => 'Taigon Certified',
                    'model' => 'Series-' . $cat->id,
                    'warranty_months' => 12,
                    'status' => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                if ($hasSlug) {
                    $row['slug'] = Str::slug($demoName) . '-' . $cat->id;
                }
                if ($hasSku) {
                    $row['sku'] = 'TGN-CAT-' . str_pad((string) $cat->id, 3, '0', STR_PAD_LEFT);
                }
                DB::table('products')->insert($row);
            }
        }

        Cache::flush();
    }

    public function down(): void
    {
        // Seed migration preserves existing/restored catalog data cleanly.
    }
};
