<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory;

    protected $table = 'news';

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'penulis',
        'ringkasan',
        'konten',
        'foto',
        'youtube_url',
        'tanggal_publikasi',
        'is_published',
    ];

    /**
     * Mendapatkan embed ID YouTube dari berbagai macam format URL YouTube
     */
    public function getYoutubeIdAttribute(): ?string
    {
        if (empty($this->youtube_url)) {
            return null;
        }

        $url = $this->youtube_url;
        $pattern = '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i';
        if (preg_match($pattern, $url, $match)) {
            return $match[1];
        }

        return null;
    }

    protected $casts = [
        'tanggal_publikasi' => 'date',
        'is_published' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($item) {
            if (empty($item->slug)) {
                $item->slug = Str::slug($item->judul) . '-' . Str::random(5);
            }
            if (empty($item->tanggal_publikasi)) {
                $item->tanggal_publikasi = now()->toDateString();
            }
        });
    }
}
