<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $bottle250 = Product::updateOrCreate(
            ['slug' => 'kopisubur-spray-250ml'],
            [
                'name' => 'KopiSubur Spray 250 ml',
                'size_label' => '250 ml',
                'badge' => 'Paling Laris',
                'price' => 15000,
                'production_cost' => 9000,
                'short_description' => 'Varian utama siap semprot untuk tanaman hias indoor, balkon, dan teras rumah. Ringkas, higienis, tidak bau, dan pas di genggaman.',
                'features' => [
                    'Botol spray PET 250 ml dengan nozzle mist halus',
                    '100% organik: ampas kopi + air cucian beras + EM4',
                    'Cairan cokelat jernih, tersaring rapat, tidak menyumbat',
                    'Stiker label anti-air (waterproof) tahan lembap',
                ],
                'image_path' => 'images/kopisubur-bottle.jpg',
                'is_featured' => true,
                'stock' => 50,
            ]
        );

        $bottle500 = Product::updateOrCreate(
            ['slug' => 'kopisubur-spray-500ml'],
            [
                'name' => 'KopiSubur Spray 500 ml',
                'size_label' => '500 ml',
                'badge' => 'Lebih Hemat',
                'price' => 20000,
                'production_cost' => 12000,
                'short_description' => 'Isi 2x lebih banyak untuk koleksi tanaman rumah yang rimbun, kebun sayur urban farming, dan perawatan rutin mingguan.',
                'features' => [
                    'Botol spray PET 500 ml dengan trigger ergonomis',
                    'Nutrisi NPK alami terfermentasi 7–14 hari',
                    'Aman untuk indoor, tidak mengganggu pernapasan',
                    'Membantu mengusir hama alami (semut & bekicot)',
                ],
                'image_path' => 'images/kopisubur-bottle.jpg',
                'is_featured' => false,
                'stock' => 35,
            ]
        );

        Product::updateOrCreate(
            ['slug' => 'kopisubur-refill-250ml'],
            [
                'name' => 'Layanan Isi Ulang (Refill)',
                'size_label' => 'Refill 250 ml',
                'badge' => 'Zero Waste',
                'price' => 10000,
                'production_cost' => 4000,
                'short_description' => 'Bawa kembali botol KopiSubur lama Anda untuk diisi ulang. Lebih hemat sekaligus ikut mengurangi limbah plastik kemasan.',
                'features' => [
                    'Mendukung ekonomi sirkular & gaya hidup zero waste',
                    'Formula fermentasi EM4 anti-bau yang sama',
                    'Cocok untuk pelanggan tetap & komunitas tanaman',
                    'Tersedia juga kerja sama titip jual toko bunga lokal',
                ],
                'image_path' => 'images/kopisubur-lifestyle.jpg',
                'is_featured' => false,
                'stock' => 100,
            ]
        );

        if (Order::count() === 0) {
            Order::create([
                'order_code' => 'KS-2026-001',
                'product_id' => $bottle250->id,
                'customer_name' => 'Ibu Ratna Sari',
                'customer_phone' => '0812-8834-1120',
                'customer_type' => 'Rumah Tangga / Penghobi',
                'quantity' => 2,
                'unit_price' => $bottle250->price,
                'total_price' => $bottle250->price * 2,
                'delivery_address' => 'Perumahan Bintaro Jaya Sektor 7, Tangerang Selatan',
                'notes' => 'Untuk tanaman monstera & aglonema di teras rumah.',
                'status' => 'selesai',
            ]);

            Order::create([
                'order_code' => 'KS-2026-002',
                'product_id' => $bottle500->id,
                'customer_name' => 'Komunitas Kebun Warga Sawah Baru',
                'customer_phone' => '0857-7092-4418',
                'customer_type' => 'Komunitas Urban Farming',
                'quantity' => 5,
                'unit_price' => $bottle500->price,
                'total_price' => $bottle500->price * 5,
                'delivery_address' => 'Jl. Cendrawasih Raya, Ciputat, Tangerang Selatan',
                'notes' => 'Kebutuhan rutin kebun sayur hidroponik & pot warga.',
                'status' => 'diproses',
            ]);

            Order::create([
                'order_code' => 'KS-2026-003',
                'product_id' => $bottle250->id,
                'customer_name' => 'Toko Bunga Hijau Asri',
                'customer_phone' => '0813-9102-6675',
                'customer_type' => 'Toko Bunga / Mitra Titip Jual',
                'quantity' => 10,
                'unit_price' => $bottle250->price,
                'total_price' => $bottle250->price * 10,
                'delivery_address' => 'Jl. Boulevard Bintaro Jaya, Pondok Aren',
                'notes' => 'Batch awal titip jual di etalase perawatan tanaman.',
                'status' => 'baru',
            ]);
        }
    }
}
