<?php

namespace App\Traits;

/**
 * Menghasilkan $model->image_url.
 * Kalau file gambar belum ada di public/images, otomatis pakai placeholder
 * supaya halaman TIDAK error / gambar rusak.
 */
trait HasImageUrl
{
    public function getImageUrlAttribute(): string
    {
        $column = $this->imageColumn ?? 'gambar';
        $file = $this->{$column};

        if ($file && file_exists(public_path('images/' . $file))) {
            return asset('images/' . $file);
        }

        return asset('images/placeholder.svg');
    }

    public function getHasImageAttribute(): bool
    {
        $column = $this->imageColumn ?? 'gambar';
        $file = $this->{$column};

        return (bool) ($file && file_exists(public_path('images/' . $file)));
    }
}
