<?php

namespace App\Http\Controllers;

use App\Models\SchoolSetting;
use Illuminate\Http\Request;

class SchoolSettingController extends Controller
{
    public function index()
    {
        $setting = SchoolSetting::getSetting();
        return view('settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = SchoolSetting::getSetting();

        $validated = $request->validate([
            'nama_sekolah' => 'required|string|max:150',
            'npsn' => 'required|string|max:20',
            'alamat' => 'nullable|string',
            'jam_masuk' => 'required',
            'batas_terlambat' => 'required',
            'jam_pulang' => 'required',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
            'radius_meter' => 'required|integer|min:10',
            'email_sekolah' => 'nullable|email',
            'no_telp' => 'nullable|string|max:30',
            'nama_kepsek' => 'nullable|string|max:150',
            'nip_kepsek' => 'nullable|string|max:50',
        ]);

        $setting->update($validated);

        return redirect()->route('settings.index')->with('success', 'Pengaturan sekolah berhasil diperbarui!');
    }
}
