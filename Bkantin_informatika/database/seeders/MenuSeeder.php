<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $daftarMenu = [
            [
                'nama' => 'Pecel',
                'harga' => 15000,
                'kategori' => 'makanan',
                'tersedia' => true,
            ],
            [
                'nama' => 'Es Teh Manis Jumbo',
                'harga' => 5000,
                'kategori' => 'minuman',
                'tersedia' => true,
            ],
            [
                'nama' => 'Nasi Goreng',
                'harga' => 5000,
                'kategori' => 'makanan',
                'tersedia' => true,
            ],
        ];

        foreach ($daftarMenu as $menu) {
            Menu::create($menu);
        }
    }
}
