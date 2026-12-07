<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Upload gambar ke public/images/{folder}.
 * Nilai yang dikembalikan (disimpan ke database) = "folder/namafile.jpg"
 * (atau "namafile.jpg" saja kalau folder kosong, seperti data project lama).
 */
trait UploadsImage
{
    protected function uploadImage(UploadedFile $file, string $folder = ''): string
    {
        $folder = trim($folder, '/');
        $dir = public_path('images' . ($folder !== '' ? '/' . $folder : ''));

        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $name = time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $name);

        return ($folder !== '' ? $folder . '/' : '') . $name;
    }

    protected function deleteImage(?string $path): void
    {
        if ($path && file_exists(public_path('images/' . $path)) && is_file(public_path('images/' . $path))) {
            @unlink(public_path('images/' . $path));
        }
    }
}
