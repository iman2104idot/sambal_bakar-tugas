<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Artikel;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        $artikels = [
            [
                'judul' => 'Promo Hemat Sambal Bakar Indonesia',
                'slug' => 'promo-hemat-sambal-bakar',
                'gambar' => 'images/artikel/promo-hemat.jpg',
                'penulis' => 'Tim Sambal Bakar Indonesia',
                'ringkasan' => 'Cari tahu informasi penawaran dan promo menarik untuk menikmati menu favoritmu.',
                'isi' => 'Sambal Bakar Indonesia menghadirkan informasi promo untuk membantu pelanggan mendapatkan pengalaman bersantap yang lebih hemat. Periksa informasi resmi di outlet atau saluran resmi Sambal Bakar Indonesia untuk mengetahui promo yang sedang berlaku, syarat, dan periode penggunaannya.',
                'tanggal_publikasi' => '2026-10-14',
            ],
            [
                'judul' => 'Informasi Diskon Menu Pilihan',
                'slug' => 'informasi-diskon-menu-pilihan',
                'gambar' => 'images/artikel/diskon-menu.jpg',
                'penulis' => 'Tim Sambal Bakar Indonesia',
                'ringkasan' => 'Temukan informasi diskon menu pilihan dan ketentuan penggunaannya.',
                'isi' => 'Pelanggan dapat memeriksa informasi diskon menu melalui saluran resmi Sambal Bakar Indonesia. Ketersediaan menu, besaran diskon, periode promo, dan syarat penggunaan dapat berbeda sesuai ketentuan yang berlaku.',
                'tanggal_publikasi' => '2026-10-13',
            ],
            [
                'judul' => 'Kenali Menu Terbaru Sambal Bakar',
                'slug' => 'menu-terbaru-sambal-bakar',
                'gambar' => 'images/artikel/menu-terbaru.jpg',
                'penulis' => 'Tim Sambal Bakar Indonesia',
                'ringkasan' => 'Ikuti informasi terbaru mengenai pilihan menu Sambal Bakar Indonesia.',
                'isi' => 'Halaman ini menjadi tempat untuk mendapatkan informasi mengenai menu baru, perubahan pilihan hidangan, dan ketersediaan produk. Untuk memastikan menu terbaru yang benar-benar tersedia, pelanggan dapat menghubungi outlet Sambal Bakar Indonesia.',
                'tanggal_publikasi' => '2026-10-12',
            ],
            [
                'judul' => 'Update Ketersediaan Menu Favorit',
                'slug' => 'update-ketersediaan-menu-favorit',
                'gambar' => 'images/artikel/update-menu.jpg',
                'penulis' => 'Tim Sambal Bakar Indonesia',
                'ringkasan' => 'Dapatkan informasi mengenai ketersediaan menu sebelum melakukan pemesanan.',
                'isi' => 'Ketersediaan menu dapat berubah sesuai kondisi operasional outlet. Pelanggan disarankan memeriksa daftar menu terbaru atau menghubungi outlet sebelum melakukan pemesanan agar memperoleh informasi yang sesuai.',
                'tanggal_publikasi' => '2026-10-11',
            ],
            [
                'judul' => 'Rayakan Momen Spesial Bersama Sambal Bakar',
                'slug' => 'momen-spesial-sambal-bakar',
                'gambar' => 'images/artikel/momen-spesial.jpg',
                'penulis' => 'Tim Sambal Bakar Indonesia',
                'ringkasan' => 'Ikuti informasi kegiatan dan penawaran spesial pada momen perayaan Sambal Bakar Indonesia.',
                'isi' => 'Momen perayaan dapat menjadi kesempatan untuk berbagi pengalaman kuliner bersama pelanggan. Informasi mengenai kegiatan, penawaran khusus, tanggal perayaan, dan ketentuan promo akan mengikuti pengumuman resmi Sambal Bakar Indonesia.',
                'tanggal_publikasi' => '2026-10-10',
            ],
            [
                'judul' => 'Informasi Perayaan Ulang Tahun Sambal Bakar',
                'slug' => 'ulang-tahun-sambal-bakar',
                'gambar' => 'images/artikel/ulang-tahun.jpg',
                'penulis' => 'Tim Sambal Bakar Indonesia',
                'ringkasan' => 'Pantau informasi perayaan ulang tahun dan kegiatan spesial untuk pelanggan.',
                'isi' => 'Halaman ini menyajikan informasi mengenai perayaan ulang tahun Sambal Bakar Indonesia apabila tersedia pengumuman resmi. Informasi tanggal, kegiatan, hadiah, atau promo ulang tahun akan diperbarui berdasarkan informasi yang telah dikonfirmasi.',
                'tanggal_publikasi' => '2026-10-09',
            ],
        ];

        foreach ($artikels as $artikel) {
            Artikel::updateOrCreate(
                ['slug' => $artikel['slug']],
                $artikel
            );
        }
    }
}