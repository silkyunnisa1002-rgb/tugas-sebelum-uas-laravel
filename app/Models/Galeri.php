<?php

namespace App\Models;

use App\Traits\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasImageUrl;

    protected $table = 'galeris';

    protected $fillable = ['judul', 'keterangan', 'gambar'];
}
