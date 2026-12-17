<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Makanan Utama',
                'description' => 'Menu makanan utama seperti nasi goreng, mie goreng, bakso, ayam geprek, dll',
                'icon' => 'spaghetti',
            ],
            [
                'name' => 'Cemilan',
                'description' => 'Snack dan cemilan seperti kentang goreng, pisang goreng, donat, dll',
                'icon' => 'cheesecake',
            ],
            [
                'name' => 'Minuman',
                'description' => 'Minuman segar, kopi, teh, dan air mineral',
                'icon' => 'coffee',
            ],
            [
                'name' => 'Salad',
                'description' => 'Salad segar',
                'icon' => 'salad',
            ],
            [
                'name' => 'Cepat Saji',
                'description' => 'makanan cepat saji seperti burger, kentang, dll',
                'icon' => 'cheeseburger',
            ],
            [
                'name' => 'Buah-buahan',
                'description' => 'Buah-buahan segar dan sehat',
                'icon' => 'fruit',
            ]
        ];

        // Hapus kategori lama yang tidak memiliki produk terkait
        Category::whereDoesntHave('products')->delete();

        // Buat atau perbarui berdasarkan nama
        foreach ($categories as $item) {
            Category::updateOrCreate(
                ['name' => $item['name']],
                [
                    'description' => $item['description'],
                    'icon' => $item['icon'],
                ]
            );
        }
    }
}
