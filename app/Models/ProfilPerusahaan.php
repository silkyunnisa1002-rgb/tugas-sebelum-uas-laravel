<?php

namespace App\Models;

use App\Traits\HasImageUrl;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class ProfilPerusahaan extends Model
{
    use HasImageUrl;

    protected $table = 'profil_perusahaans';

    protected $fillable = [
        'nama_usaha', 'tagline', 'tentang', 'visi', 'misi',
        'alamat', 'telepon', 'whatsapp', 'email', 'instagram',
        'jam_operasional', 'gambar',
    ];

    /** Data profil yang dipakai website. Kalau belum ada / tabel belum dimigrasi -> pakai default (tidak error). */
    public static function current(): self
    {
        try {
            $profil = static::query()->first();
        } catch (Throwable $e) {
            $profil = null;
        }

        return $profil ?? new static([
            'nama_usaha' => 'Florelle Florist',
            'tagline' => 'Rangkai momen indahmu dengan bunga segar',
            'tentang' => 'Toko bunga yang melayani buket, bunga papan, dan dekorasi acara.',
            'visi' => '',
            'misi' => '',
            'alamat' => '-',
            'telepon' => '-',
            'whatsapp' => '',
            'email' => '-',
            'instagram' => '',
            'jam_operasional' => '-',
        ]);
    }

    public function getMisiListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->misi))));
    }

    public function getWaLinkAttribute(): string
    {
        $nomor = preg_replace('/\D/', '', (string) $this->whatsapp);

        return $nomor ? 'https://wa.me/' . $nomor : '#';
    }
}
