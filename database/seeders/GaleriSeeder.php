<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Buket Mawar Merah', 'Dirangkai untuk perayaan anniversary.'],
            ['Dekorasi Pelaminan', 'Konsep rustic dengan bunga putih.'],
            ['Bunga Papan Pembukaan Toko', 'Ucapan selamat untuk pelanggan setia kami.'],
            ['Buket Wisuda', 'Bunga matahari untuk para wisudawan.'],
            ['Rangkaian Meja Tulip', 'Mempercantik ruang tamu.'],
            ['Hampers Valentine', 'Bunga dan cokelat spesial.'],
            ['Workshop Merangkai Bunga', 'Belajar membuat buket bersama.'],
            ['Suasana Toko', 'Pilihan bunga segar setiap hari.'],
        ];

        foreach ($data as $i => [$judul, $ket]) {
            Galeri::create([
                'judul' => $judul,
                'keterangan' => $ket,
                'gambar' => 'galeri/galeri-' . ($i + 1) . '.jpg',
            ]);
        }
    }
}
