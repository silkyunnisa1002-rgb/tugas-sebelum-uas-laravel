<?php

namespace App\Models;

use App\Traits\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasImageUrl;

    protected $table = 'produks';

    protected $fillable = ['nama', 'kategori', 'harga', 'stok', 'deskripsi', 'gambar', 'status'];

    public const KATEGORI = ['Buket', 'Bunga Papan', 'Standing Flower', 'Bunga Meja', 'Hampers'];

    public function getHargaRupiahAttribute(): string
    {
        return 'Rp ' . number_format((int) $this->harga, 0, ',', '.');
    }
}
