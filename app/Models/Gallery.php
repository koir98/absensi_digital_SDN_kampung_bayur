<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'judul',
        'kategori',
        'tipe', // 'foto' atau 'video'
        'foto', // Thumbnail atau foto kegiatan
        'video_url', // File path video lokal atau link YouTube
        'keterangan',
    ];
}
