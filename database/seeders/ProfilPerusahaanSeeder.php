<?php

namespace Database\Seeders;

use App\Models\ProfilPerusahaan;
use Illuminate\Database\Seeder;

class ProfilPerusahaanSeeder extends Seeder
{
    public function run(): void
    {
        ProfilPerusahaan::create([
            'nama_usaha' => 'Florelle Florist',
            'tagline' => 'Rangkai momen indahmu dengan bunga segar',
            'tentang' => "Florelle Florist adalah toko bunga yang melayani pemesanan buket, bunga papan, standing flower, hampers, dan dekorasi acara. Kami memilih bunga segar setiap hari dan merangkainya dengan sepenuh hati agar setiap momen spesial Anda semakin berkesan.\n\nBerawal dari usaha kecil di rumah, kini kami melayani pesanan untuk ulang tahun, wisuda, pernikahan, hingga acara perusahaan dengan pengiriman ke seluruh wilayah sekitar.",
            'visi' => 'Menjadi toko bunga pilihan utama yang menghadirkan kebahagiaan melalui rangkaian bunga berkualitas.',
            'misi' => "Menyediakan bunga segar dengan kualitas terbaik.\nMerangkai setiap pesanan dengan desain yang rapi dan kreatif.\nMemberikan pelayanan ramah dan pengiriman tepat waktu.\nMenawarkan harga yang terjangkau untuk semua kalangan.",
            'alamat' => 'Jl. Raya Pamulang No. 12, Tangerang Selatan, Banten',
            'telepon' => '0812-3456-7890',
            'whatsapp' => '6281234567890',
            'email' => 'halo@florelle.test',
            'instagram' => 'florelle.florist',
            'jam_operasional' => 'Setiap hari, 08.00 - 20.00 WIB',
            'gambar' => 'profil/toko.jpg',
        ]);
    }
}
