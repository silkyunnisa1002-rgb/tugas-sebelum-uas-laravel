<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'judul' => '5 Tips Merawat Buket Bunga Agar Tahan Lama',
                'gambar' => 'artikel/tips-merawat-buket.jpg',
                'isi' => "Buket bunga segar bisa bertahan lebih lama kalau dirawat dengan benar. Langkah pertama, segera lepaskan wrapping dan masukkan tangkai ke dalam vas berisi air bersih.\n\nPotong ujung tangkai secara miring sekitar 2 cm setiap dua hari sekali agar penyerapan air tetap lancar. Buang juga daun yang terendam air karena dapat membuat air cepat keruh.\n\nLetakkan bunga di tempat sejuk, jauh dari sinar matahari langsung, kipas angin, dan buah-buahan yang sudah matang. Ganti air setiap hari dan tambahkan sedikit gula atau sachet pengawet bunga.",
            ],
            [
                'judul' => 'Arti Warna Mawar dan Kapan Waktu Tepat Memberikannya',
                'gambar' => 'artikel/arti-warna-mawar.jpg',
                'isi' => "Setiap warna mawar punya makna tersendiri. Mawar merah melambangkan cinta yang mendalam, cocok untuk pasangan. Mawar putih melambangkan ketulusan dan awal yang baru, sering dipilih untuk pernikahan.\n\nMawar pink menyiratkan rasa terima kasih dan kekaguman, sedangkan mawar kuning melambangkan persahabatan dan keceriaan. Pilih warna yang sesuai agar pesan di balik bunga tersampaikan dengan tepat.",
            ],
            [
                'judul' => 'Rekomendasi Bunga untuk Hadiah Wisuda',
                'gambar' => 'artikel/bunga-wisuda.jpg',
                'isi' => "Wisuda adalah momen yang hanya terjadi sekali, jadi hadiah bunga sebaiknya berkesan. Bunga matahari dipilih banyak orang karena warnanya cerah dan melambangkan semangat serta harapan.\n\nUntuk tampilan lebih elegan, kombinasikan mawar, gerbera, dan baby breath. Kami juga menyediakan paket buket satuan hingga paket massal untuk wisuda satu angkatan.",
            ],
            [
                'judul' => 'Cara Memilih Bunga Papan yang Tepat untuk Acara',
                'gambar' => 'artikel/memilih-bunga-papan.jpg',
                'isi' => "Bunga papan biasa dikirim untuk ucapan selamat, pembukaan usaha, maupun belasungkawa. Tentukan dulu jenis acaranya karena akan memengaruhi pilihan warna dan kata-kata pada papan.\n\nUntuk ucapan selamat pilih warna cerah seperti pink, kuning, dan oranye. Untuk duka cita, gunakan dominasi warna putih. Pastikan alamat dan jam pengiriman jelas agar bunga tiba sebelum acara dimulai.",
            ],
        ];

        foreach ($data as $a) {
            Artikel::create([
                'judul' => $a['judul'],
                'slug' => Artikel::buatSlug($a['judul']),
                'isi' => $a['isi'],
                'gambar' => $a['gambar'],
                'penulis' => 'Admin Florelle',
                'status' => 'publish',
            ]);
        }
    }
}
