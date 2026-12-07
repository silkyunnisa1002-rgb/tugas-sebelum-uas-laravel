<?php

namespace App\Models;

use App\Traits\HasImageUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Artikel extends Model
{
    use HasImageUrl;

    protected $table = 'artikels';

    protected $fillable = ['judul', 'slug', 'isi', 'gambar', 'penulis', 'status'];

    public function getRingkasanAttribute(): string
    {
        return Str::limit(strip_tags($this->isi), 140);
    }

    /** Buat slug unik dari judul. */
    public static function buatSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul) ?: 'artikel';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
