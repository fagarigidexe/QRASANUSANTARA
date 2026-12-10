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
        // Data menu makanan
        $menus = [
            [
                'name' => 'Indomie Kuah',
                'price' => 15000,
                'description' => 'Indomie dengan kuah gurih dan lezat',
                'category' => 'makanan',
                'is_featured' => true,
                'is_active' => true,
                'image' => 'menus/indomie-kuah.jpg',
            ],
            [
                'name' => 'Seblak Pedas',
                'price' => 22000,
                'description' => 'Seblak dengan tingkat kepedasan yang pas',
                'category' => 'makanan',
                'is_featured' => true,
                'is_active' => true,
                'image' => 'menus/seblak-pedas.jpg',
            ],
            [
                'name' => 'Indomie Goreng',
                'price' => 18000,
                'description' => 'Indomie goreng yang renyah dan gurih',
                'category' => 'makanan',
                'is_featured' => true,
                'is_active' => true,
                'image' => 'menus/indomie-goreng.jpg',
            ],
            [
                'name' => 'Soto Ayam',
                'price' => 20000,
                'description' => 'Soto ayam tradisional dengan rasa nikmat',
                'category' => 'makanan',
                'is_featured' => false,
                'is_active' => true,
                'image' => 'menus/soto-ayam.jpg',
            ],
            [
                'name' => 'Gado-Gado',
                'price' => 16000,
                'description' => 'Gado-gado segar dengan kacang kental',
                'category' => 'makanan',
                'is_featured' => false,
                'is_active' => true,
                'image' => 'menus/gado-gado.jpg',
            ],
            [
                'name' => 'Lumpia Goreng',
                'price' => 12000,
                'description' => 'Lumpia goreng renyah isi sayuran',
                'category' => 'makanan',
                'is_featured' => false,
                'is_active' => true,
                'image' => 'menus/lumpia-goreng.jpg',
            ],
            [
                'name' => 'Es Teh Manis',
                'price' => 5000,
                'description' => 'Teh manis dingin penyegarun',
                'category' => 'minuman',
                'is_featured' => false,
                'is_active' => true,
                'image' => 'menus/es-teh-manis.jpg',
            ],
            [
                'name' => 'Es Jeruk',
                'price' => 8000,
                'description' => 'Jus jeruk segar asli',
                'category' => 'minuman',
                'is_featured' => false,
                'is_active' => true,
                'image' => 'menus/es-jeruk.jpg',
            ],
            [
                'name' => 'Kopi Hitam',
                'price' => 7000,
                'description' => 'Kopi hitam panas nikmat',
                'category' => 'minuman',
                'is_featured' => false,
                'is_active' => true,
                'image' => 'menus/kopi-hitam.jpg',
            ],
            [
                'name' => 'Pudding Cokelat',
                'price' => 12000,
                'description' => 'Pudding cokelat lembut dan lezat',
                'category' => 'dessert',
                'is_featured' => false,
                'is_active' => true,
                'image' => 'menus/pudding-cokelat.jpg',
            ],
            [
                'name' => 'Es Cendol',
                'price' => 10000,
                'description' => 'Es cendol tradisional segar',
                'category' => 'dessert',
                'is_featured' => false,
                'is_active' => true,
                'image' => 'menus/es-cendol.jpg',
            ],
            [
                'name' => 'Martabak Manis',
                'price' => 25000,
                'description' => 'Martabak manis dengan topping pilihan',
                'category' => 'dessert',
                'is_featured' => false,
                'is_active' => true,
                'image' => 'menus/martabak-manis.jpg',
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
