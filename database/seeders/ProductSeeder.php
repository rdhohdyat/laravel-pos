<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $cat = fn(string $name) => DB::table('categories')->where('name', $name)->value('id');

        $makanan = $cat('Makanan Utama');
        $cemilan = $cat('Cemilan');
        $minuman = $cat('Minuman');

        $products = [
            // Makanan Utama
            [
                'category_id'    => $makanan,
                'name'           => 'Nasi Goreng Spesial',
                'sku'            => 'FOD-NASGOR',
                'purchase_price' => 12000,
                'selling_price'  => 20000,
                'stock'          => 50,
                'status'         => 'Active',
                'image'          => 'products/nasi_goreng.jpg',
            ],
            [
                'category_id'    => $makanan,
                'name'           => 'Mie Goreng Special',
                'sku'            => 'FOD-MIEGOR',
                'purchase_price' => 10000,
                'selling_price'  => 18000,
                'stock'          => 45,
                'status'         => 'Active',
                'image'          => 'products/mie_goreng.jpg',
            ],
            [
                'category_id'    => $makanan,
                'name'           => 'Bakso Sapi Urat',
                'sku'            => 'FOD-BAKSO',
                'purchase_price' => 11000,
                'selling_price'  => 19000,
                'stock'          => 40,
                'status'         => 'Active',
                'image'          => 'products/bakso.webp',
            ],
            [
                'category_id'    => $makanan,
                'name'           => 'Ayam Bakar Madu',
                'sku'            => 'FOD-AYMBAK',
                'purchase_price' => 16000,
                'selling_price'  => 26000,
                'stock'          => 30,
                'status'         => 'Active',
                'image'          => 'products/ayam_bakar.jpg',
            ],
            [
                'category_id'    => $makanan,
                'name'           => 'Ayam Goreng Serundeng',
                'sku'            => 'FOD-AYMGOR',
                'purchase_price' => 15000,
                'selling_price'  => 24000,
                'stock'          => 35,
                'status'         => 'Active',
                'image'          => 'products/ayam_goreng.webp',
            ],
            [
                'category_id'    => $makanan,
                'name'           => 'Ayam Geprek Pedas',
                'sku'            => 'FOD-AYMGEP',
                'purchase_price' => 12000,
                'selling_price'  => 20000,
                'stock'          => 50,
                'status'         => 'Active',
                'image'          => 'products/ayam_geprek.png',
            ],

            // Cemilan
            [
                'category_id'    => $cemilan,
                'name'           => 'Kentang Goreng (French Fries)',
                'sku'            => 'SNK-FRIES',
                'purchase_price' => 8000,
                'selling_price'  => 15000,
                'stock'          => 60,
                'status'         => 'Active',
                'image'          => 'products/kentang_goreng.jpg',
            ],
            [
                'category_id'    => $cemilan,
                'name'           => 'Pisang Goreng Keju',
                'sku'            => 'SNK-PISGOR',
                'purchase_price' => 7000,
                'selling_price'  => 13000,
                'stock'          => 40,
                'status'         => 'Active',
                'image'          => 'products/pisang_goreng.jpg',
            ],
            [
                'category_id'    => $cemilan,
                'name'           => 'Donat Glaze',
                'sku'            => 'SNK-DONUT',
                'purchase_price' => 5000,
                'selling_price'  => 10000,
                'stock'          => 80,
                'status'         => 'Active',
                'image'          => 'products/donat.webp',
            ],

            // Minuman
            [
                'category_id'    => $minuman,
                'name'           => 'Es Teh Manis',
                'sku'            => 'DRK-ESTEH',
                'purchase_price' => 2000,
                'selling_price'  => 5000,
                'stock'          => 150,
                'status'         => 'Active',
                'image'          => 'products/teh_es.jpg',
            ],
            [
                'category_id'    => $minuman,
                'name'           => 'Es Jeruk Peras',
                'sku'            => 'DRK-ESJRK',
                'purchase_price' => 3000,
                'selling_price'  => 7000,
                'stock'          => 100,
                'status'         => 'Active',
                'image'          => 'products/es_jeruk.jpg',
            ],
            [
                'category_id'    => $minuman,
                'name'           => 'Kopi Hitam Robusta',
                'sku'            => 'DRK-KOPI',
                'purchase_price' => 4000,
                'selling_price'  => 10000,
                'stock'          => 90,
                'status'         => 'Active',
                'image'          => 'products/kopi_hitam.jpg',
            ],
            [
                'category_id'    => $minuman,
                'name'           => 'Air Mineral Dingin',
                'sku'            => 'DRK-AQUA',
                'purchase_price' => 1500,
                'selling_price'  => 4000,
                'stock'          => 200,
                'status'         => 'Active',
                'image'          => 'products/air_mineral.jpg',
            ],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert([
                'category_id'    => $product['category_id'],
                'name'           => $product['name'],
                'sku'            => $product['sku'],
                'purchase_price' => $product['purchase_price'],
                'selling_price'  => $product['selling_price'],
                'stock'          => $product['stock'],
                'status'         => $product['status'],
                'barcode'        => null,
                'image'          => $product['image'],
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }
    }
}
