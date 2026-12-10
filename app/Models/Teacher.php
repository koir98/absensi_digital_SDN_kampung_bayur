<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Teacher extends Model
{
    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nip',
        'nuptk',
        'pangkat_gol',
        'jabatan',
        'status_kepegawaian',
        'no_hp',
        'alamat',
        'foto',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function managedClass()
    {
        return $this->hasOne(SchoolClass::class, 'wali_kelas_id', 'user_id');
    }
}
