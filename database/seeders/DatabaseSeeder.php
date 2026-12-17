<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ── Users ─────────────────────────────────────────────────────────
        User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'avatar' => 'avatars/owner.jpg',
        ]);

        User::create([
            'name' => 'Owner Bisnis',
            'username' => 'owner',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'avatar' => 'avatars/owner2.jpg',
        ]);

        // ── Cashier ─────────────────────────────────────────────────
        $cashiers = [
            ['name' => 'Emma Johnson', 'username' => 'kasir1'],
            ['name' => 'Olivia Brown', 'username' => 'kasir2'],
            ['name' => 'Sophia Williams', 'username' => 'kasir3'],
            ['name' => 'Isabella Miller', 'username' => 'kasir4'],
            ['name' => 'Charlotte Davis', 'username' => 'kasir5'],
            ['name' => 'Amelia Wilson', 'username' => 'kasir6'],
        ];

        foreach ($cashiers as $cashier) {
            User::create([
                'name' => $cashier['name'],
                'username' => $cashier['username'],
                'password' => Hash::make('password'),
                'role' => 'cashier',
                'avatar' => 'avatars/' . $cashier['username'] . '.jpg',
            ]);
        }


        // ── Categories & Products ─────────────────────────────────────────
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}
