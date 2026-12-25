<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['nama_menu' => 'Ayam', 'harga' => 15000],
            ['nama_menu' => 'Tahu', 'harga' => 2000],
            ['nama_menu' => 'Tempe', 'harga' => 2000],
            ['nama_menu' => 'Kol Goreng', 'harga' => 3000],
            ['nama_menu' => 'Jukut Goreng', 'harga' => 3000],
            ['nama_menu' => 'Nasi', 'harga' => 5000],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
