<?php

namespace App\Models;

use App\Traits\HasImageUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Di website toko bunga, "Project" dipakai sebagai PORTOFOLIO
 * (dekorasi pelaminan, bunga acara, dll).
 * Kolom lama dipertahankan: title, description, teknologi (= jenis bunga/tema), image, status.
 */
class Project extends Model
{
    use HasFactory, HasImageUrl;

    protected $table = 'projects';

    protected $imageColumn = 'image';

    protected $fillable = [
        'title',
        'description',
        'teknologi',
        'image',
        'status',
    ];
}
