<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

/** Data PORTOFOLIO toko bunga (memakai tabel projects yang sudah ada). */
class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            ['title' => 'Dekorasi Pelaminan Mawar Putih', 'description' => 'Dekorasi pelaminan sederhana dengan dominasi mawar putih dan baby breath untuk resepsi 200 tamu.', 'teknologi' => 'Mawar putih & baby breath', 'image' => 'portofolio/pelaminan-mawar-putih.jpg', 'status' => 'selesai'],
            ['title' => 'Rangkaian Bunga Seminar Nasional', 'description' => 'Rangkaian bunga meja dan standing flower untuk seminar nasional di aula kampus.', 'teknologi' => 'Gerbera & krisan', 'image' => 'portofolio/seminar-nasional.jpg', 'status' => 'selesai'],
            ['title' => 'Backdrop Lamaran Pastel', 'description' => 'Backdrop lamaran bertema pastel lembut, lengkap dengan hand bouquet pengantin.', 'teknologi' => 'Peony & lisianthus', 'image' => 'portofolio/backdrop-lamaran.jpg', 'status' => 'selesai'],
            ['title' => 'Bunga Papan Grand Opening Kafe', 'description' => 'Pengerjaan 20 bunga papan ucapan selamat untuk pembukaan kafe baru.', 'teknologi' => 'Bunga papan campuran', 'image' => 'portofolio/grand-opening-kafe.jpg', 'status' => 'selesai'],
            ['title' => 'Dekorasi Wisuda Fakultas', 'description' => 'Paket buket wisuda massal dan photobooth bunga untuk acara wisuda fakultas.', 'teknologi' => 'Bunga matahari & mawar', 'image' => 'portofolio/wisuda-fakultas.jpg', 'status' => 'selesai'],
            ['title' => 'Dekorasi Gala Dinner', 'description' => 'Centerpiece meja bundar untuk gala dinner perusahaan (sedang dalam pengerjaan).', 'teknologi' => 'Anggrek & mawar merah', 'image' => 'portofolio/gala-dinner.jpg', 'status' => 'In Progress'],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
