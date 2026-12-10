<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSetting extends Model
{
    protected $fillable = [
        'nama_sekolah',
        'npsn',
        'alamat',
        'jam_masuk',
        'batas_terlambat',
        'jam_pulang',
        'latitude',
        'longitude',
        'radius_meter',
        'email_sekolah',
        'no_telp',
        'nama_kepsek',
        'nip_kepsek',
        'logo',
    ];

    public static function getSetting()
    {
        $setting = static::first();
        if ($setting) {
            return $setting;
        }

        return static::create([
            'nama_sekolah' => 'SD N KAMPUNG BAYUR',
            'npsn' => '20602992',
            'alamat' => 'Jl. Cadas Kampung Bayur, Desa Lebak Wangi, Kec. Sepatan Timur, Kab. Tangerang, Banten',
            'jam_masuk' => '07:00:00',
            'batas_terlambat' => '07:15:00',
            'jam_pulang' => '12:30:00',
            'latitude' => '-6.142545',
            'longitude' => '106.599709',
            'radius_meter' => 150,
            'email_sekolah' => 'sdnegerikampungbayur@gmail.com',
            'no_telp' => '-',
            'nama_kepsek' => 'Neneng Komariah',
            'nip_kepsek' => '-',
        ]);
    }
}
