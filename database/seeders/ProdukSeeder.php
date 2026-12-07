<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Buket Mawar Merah Romantis', 'Buket', 185000, 12, 'Buket 12 tangkai mawar merah segar dengan wrapping kertas premium dan pita satin. Cocok untuk anniversary dan hari spesial pasangan.', 'produk/buket-mawar-merah.jpg'],
            ['Buket Pink Pastel', 'Buket', 165000, 15, 'Perpaduan mawar pink, lisianthus, dan baby breath dengan nuansa pastel lembut. Favorit untuk hadiah ulang tahun.', 'produk/buket-pink-pastel.jpg'],
            ['Buket Wisuda Matahari', 'Buket', 150000, 20, 'Bunga matahari ceria dengan aksen daun eucalyptus. Pilihan terbaik untuk ucapan selamat wisuda.', 'produk/buket-wisuda-matahari.jpg'],
            ['Money Bouquet Mawar', 'Buket', 300000, 6, 'Buket uang dengan hiasan mawar. Nominal uang bisa disesuaikan dengan permintaan pemesan.', 'produk/money-bouquet.jpg'],
            ['Bunga Papan Congratulations', 'Bunga Papan', 450000, 8, 'Bunga papan ucapan selamat ukuran standar (2x1,5 m) dengan bunga segar pilihan. Gratis kartu ucapan.', 'produk/papan-congratulations.jpg'],
            ['Bunga Papan Duka Cita', 'Bunga Papan', 475000, 5, 'Bunga papan turut berduka cita dengan rangkaian bunga putih yang anggun dan penuh ketulusan.', 'produk/papan-duka-cita.jpg'],
            ['Standing Flower Wedding', 'Standing Flower', 650000, 4, 'Standing flower untuk dekorasi pernikahan dengan mawar putih, hydrangea, dan daun-daun pilihan.', 'produk/standing-wedding.jpg'],
            ['Rangkaian Meja Tulip', 'Bunga Meja', 220000, 9, 'Rangkaian bunga tulip dalam vas kaca untuk mempercantik meja ruang tamu atau meja kerja.', 'produk/meja-tulip.jpg'],
            ['Hampers Bunga & Cokelat', 'Hampers', 275000, 10, 'Hampers berisi buket mini, cokelat premium, dan kartu ucapan. Manis untuk hadiah orang tersayang.', 'produk/hampers-cokelat.jpg'],
            ['Dried Flower Box', 'Hampers', 195000, 3, 'Kotak berisi bunga kering tahan lama, dekoratif dan awet berbulan-bulan.', 'produk/dried-flower-box.jpg'],
        ];

        foreach ($data as [$nama, $kategori, $harga, $stok, $deskripsi, $gambar]) {
            Produk::create([
                'nama' => $nama,
                'kategori' => $kategori,
                'harga' => $harga,
                'stok' => $stok,
                'deskripsi' => $deskripsi,
                'gambar' => $gambar,
                'status' => 'tersedia',
            ]);
        }
    }
}
