<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'nip',
        'jabatan',
        'no_hp',
        'alamat',
        'foto',
        'status_aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status_aktif' => 'boolean',
        ];
    }

    public function teacherProfile(): HasOne
    {
        return $this->hasOne(Teacher::class, 'user_id');
    }

    public function managedClass(): HasOne
    {
        return $this->hasOne(SchoolClass::class, 'wali_kelas_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(TeacherAttendance::class, 'user_id');
    }

    public function todayAttendance()
    {
        return $this->attendances()->whereDate('tanggal', today())->first();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    public function isKepsek(): bool
    {
        return $this->role === 'kepala_sekolah';
    }

    /**
     * Cek apakah guru berhak mengakses class_id tertentu
     */
    public function canAccessClass($classId): bool
    {
        if ($this->isAdmin() || $this->isKepsek()) {
            return true;
        }

        if ($this->isGuru() && $this->managedClass) {
            return (int)$this->managedClass->id === (int)$classId;
        }

        return false;
    }
}
