<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['nama' => 'Espresso', 'kategori' => 'minuman', 'harga' => 12000, 'gambar' => 'menu/espresso.jpg'],
            ['nama' => 'Kopi Susu', 'kategori' => 'minuman', 'harga' => 18000, 'gambar' => 'menu/kopi-susu.jpg'],
            ['nama' => 'Americano', 'kategori' => 'minuman', 'harga' => 15000, 'gambar' => 'menu/americano.jpg'],
            ['nama' => 'Nasi Goreng', 'kategori' => 'makanan', 'harga' => 28000, 'gambar' => 'menu/nasi-goreng.jpg'],
            ['nama' => 'Kentang Goreng', 'kategori' => 'makanan', 'harga' => 15000, 'gambar' => 'menu/kentang-goreng.jpg'],
            ['nama' => 'Burger', 'kategori' => 'makanan', 'harga' => 30000, 'gambar' => 'menu/burger.jpg'],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
