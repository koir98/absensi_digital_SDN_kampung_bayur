<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    use HasFactory;

    protected $table = 'achievements';

    protected $fillable = [
        'judul',
        'kategori',
        'tingkat',
        'peringkat',
        'nama_siswa',
        'kelas',
        'penyelenggara',
        'tahun',
        'tanggal_perolehan',
        'foto',
        'deskripsi',
        'is_featured',
    ];

    protected $casts = [
        'tanggal_perolehan' => 'date',
        'is_featured' => 'boolean',
        'tahun' => 'integer',
    ];
}
