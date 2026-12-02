<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'nama_menu' => 'Ayam Bakar Sambal Bakar',
                'kategori' => 'Makanan',
                'deskripsi' => 'Ayam bakar dengan sambal khas.',
                'harga' => 55000,
                'stok' => 20,
                'gambar' => 'images/menu/ayam-bakar.jpg',
                'status' => 'Tersedia',
            ],
            [
                'nama_menu' => 'Lele Bakar Sambal Bakar',
                'kategori' => 'Makanan',
                'deskripsi' => 'Lele bakar dengan sambal pedas.',
                'harga' => 18000,
                'stok' => 0,
                'gambar' => 'images/menu/lele-bakar.jpg',
                'status' => 'Tersedia',
            ],
            [
                'nama_menu' => 'Bebek Bakar',
                'kategori' => 'Makanan',
                'deskripsi' => 'Bebek bakar dengan bumbu pilihan.',
                'harga' => 30000,
                'stok' => 10,
                'gambar' => 'images/menu/bebek-bakar.jpg',
                'status' => 'Tersedia',
            ],
            [
                'nama_menu' => 'Nasi Putih',
                'kategori' => 'Makanan',
                'deskripsi' => 'Nasi putih hangat.',
                'harga' => 5000,
                'stok' => 50,
                'gambar' => 'images/menu/nasi-putih.jpg',
                'status' => 'Tersedia',
            ],
            [
                'nama_menu' => 'Nasi Uduk',
                'kategori' => 'Makanan',
                'deskripsi' => 'Nasi uduk dengan lauk pendamping.',
                'harga' => 10000,
                'stok' => 30,
                'gambar' => 'images/menu/nasi-uduk.jpg',
                'status' => 'Tersedia',
            ],
            [
                'nama_menu' => 'Tahu Goreng',
                'kategori' => 'Makanan',
                'deskripsi' => 'Tahu goreng sebagai lauk tambahan.',
                'harga' => 10000,
                'stok' => 30,
                'gambar' => 'images/menu/tahu-goreng.jpg',
                'status' => 'Tersedia',
            ],
            [
                'nama_menu' => 'Tempe Goreng',
                'kategori' => 'Makanan',
                'deskripsi' => 'Tempe goreng gurih.',
                'harga' => 10000,
                'stok' => 30,
                'gambar' => 'images/menu/tempe-goreng.jpg',
                'status' => 'Tersedia',
            ],
            [
                'nama_menu' => 'Terong Goreng',
                'kategori' => 'Makanan',
                'deskripsi' => 'Terong goreng sebagai menu pendamping.',
                'harga' => 7000,
                'stok' => 20,
                'gambar' => 'images/menu/terong-goreng.jpg',
                'status' => 'Tersedia',
            ],
            [
                'nama_menu' => 'Es Teh Manis',
                'kategori' => 'Minuman',
                'deskripsi' => 'Teh manis dingin.',
                'harga' => 5000,
                'stok' => 40,
                'gambar' => 'images/menu/es-teh.jpg',
                'status' => 'Tersedia',
            ],
            [
                'nama_menu' => 'Es Jeruk',
                'kategori' => 'Minuman',
                'deskripsi' => 'Minuman jeruk segar.',
                'harga' => 8000,
                'stok' => 25,
                'gambar' => 'images/menu/es-jeruk.jpg',
                'status' => 'Tersedia',
            ],
            [
                'nama_menu' => 'Air Mineral',
                'kategori' => 'Minuman',
                'deskripsi' => 'Air mineral dalam kemasan.',
                'harga' => 5000,
                'stok' => 40,
                'gambar' => 'images/menu/air.jpg',
                'status' => 'Tersedia',
            ],
        ];

        foreach ($menus as $menu) {
        \App\Models\Menu::updateOrCreate(
        ['nama_menu' => $menu['nama_menu']],
        $menu
        );
        }
    }
}
