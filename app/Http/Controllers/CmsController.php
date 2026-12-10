<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CmsController extends Controller
{
    // === FASILITAS ===
    public function facilityIndex()
    {
        $facilities = Facility::latest()->get();
        return view('cms.facilities.index', compact('facilities'));
    }

    public function facilityStore(Request $request)
    {
        $request->validate([
            'nama_fasilitas' => 'required|string|max:255',
            'foto_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'deskripsi' => 'nullable|string',
        ]);

        $foto = 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=800&auto=format&fit=crop&q=80';
        if ($request->hasFile('foto_file')) {
            $file = $request->file('foto_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/facilities'), $filename);
            $foto = asset('uploads/facilities/' . $filename);
        }

        Facility::create([
            'nama_fasilitas' => $request->nama_fasilitas,
            'foto' => $foto,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('cms.facilities.index')->with('success', 'Fasilitas baru berhasil ditambahkan!');
    }

    public function facilityUpdate(Request $request, $id)
    {
        $request->validate([
            'nama_fasilitas' => 'required|string|max:255',
            'foto_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'deskripsi' => 'nullable|string',
        ]);

        $facility = Facility::findOrFail($id);
        $foto = $facility->foto;

        if ($request->hasFile('foto_file')) {
            if ($facility->foto && str_contains($facility->foto, 'uploads/facilities/')) {
                $oldPath = public_path(str_replace(asset(''), '', $facility->foto));
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $file = $request->file('foto_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/facilities'), $filename);
            $foto = asset('uploads/facilities/' . $filename);
        }

        $facility->update([
            'nama_fasilitas' => $request->nama_fasilitas,
            'foto' => $foto,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('cms.facilities.index')->with('success', 'Fasilitas berhasil diperbarui!');
    }

    public function facilityDestroy($id)
    {
        $facility = Facility::findOrFail($id);

        if ($facility->foto && str_contains($facility->foto, 'uploads/facilities/')) {
            $path = public_path(str_replace(asset(''), '', $facility->foto));
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $facility->delete();

        return redirect()->route('cms.facilities.index')->with('success', 'Fasilitas berhasil dihapus!');
    }

    // === GALERI FOTO & VIDEO KEGIATAN ===
    public function galleryIndex()
    {
        $galleries = Gallery::latest()->get();
        return view('cms.galleries.index', compact('galleries'));
    }

    public function galleryStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string',
            'tipe' => 'required|in:foto,video',
            'foto_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'video_file' => 'nullable|mimes:mp4,webm,ogg,mov|max:51200',
            'video_url' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        $foto = 'https://images.unsplash.com/photo-1577896851231-70ef18881754?w=800&auto=format&fit=crop&q=80';
        $videoUrl = null;

        if ($request->hasFile('foto_file')) {
            $file = $request->file('foto_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/galleries'), $filename);
            $foto = asset('uploads/galleries/' . $filename);
        }

        if ($request->tipe === 'video') {
            if ($request->hasFile('video_file')) {
                $vFile = $request->file('video_file');
                $vFilename = time() . '_' . uniqid() . '.' . $vFile->getClientOriginalExtension();
                $vFile->move(public_path('uploads/videos'), $vFilename);
                $videoUrl = asset('uploads/videos/' . $vFilename);
            } elseif ($request->filled('video_url')) {
                $videoUrl = $request->video_url;
            }
        }

        Gallery::create([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'tipe' => $request->tipe,
            'foto' => $foto,
            'video_url' => $videoUrl,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('cms.galleries.index')->with('success', 'Galeri ' . $request->tipe . ' baru berhasil disimpan!');
    }

    public function galleryUpdate(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string',
            'tipe' => 'required|in:foto,video',
            'foto_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'video_file' => 'nullable|mimes:mp4,webm,ogg,mov|max:51200',
            'video_url' => 'nullable|string',
            'keterangan' => 'nullable|string',
        ]);

        $gallery = Gallery::findOrFail($id);
        $foto = $gallery->foto;
        $videoUrl = $gallery->video_url;

        if ($request->hasFile('foto_file')) {
            if ($gallery->foto && str_contains($gallery->foto, 'uploads/galleries/')) {
                $oldPath = public_path(str_replace(asset(''), '', $gallery->foto));
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $file = $request->file('foto_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/galleries'), $filename);
            $foto = asset('uploads/galleries/' . $filename);
        }

        if ($request->tipe === 'video') {
            if ($request->hasFile('video_file')) {
                if ($gallery->video_url && str_contains($gallery->video_url, 'uploads/videos/')) {
                    $oldVPath = public_path(str_replace(asset(''), '', $gallery->video_url));
                    if (File::exists($oldVPath)) {
                        File::delete($oldVPath);
                    }
                }

                $vFile = $request->file('video_file');
                $vFilename = time() . '_' . uniqid() . '.' . $vFile->getClientOriginalExtension();
                $vFile->move(public_path('uploads/videos'), $vFilename);
                $videoUrl = asset('uploads/videos/' . $vFilename);
            } elseif ($request->filled('video_url')) {
                $videoUrl = $request->video_url;
            }
        }

        $gallery->update([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'tipe' => $request->tipe,
            'foto' => $foto,
            'video_url' => $videoUrl,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('cms.galleries.index')->with('success', 'Galeri ' . $request->tipe . ' berhasil diperbarui!');
    }

    public function galleryDestroy($id)
    {
        $gallery = Gallery::findOrFail($id);

        if ($gallery->foto && str_contains($gallery->foto, 'uploads/galleries/')) {
            $path = public_path(str_replace(asset(''), '', $gallery->foto));
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        if ($gallery->video_url && str_contains($gallery->video_url, 'uploads/videos/')) {
            $vPath = public_path(str_replace(asset(''), '', $gallery->video_url));
            if (File::exists($vPath)) {
                File::delete($vPath);
            }
        }

        $gallery->delete();

        return redirect()->route('cms.galleries.index')->with('success', 'Dokumentasi kegiatan berhasil dihapus!');
    }

    // === BERITA SEKOLAH ===
    public function newsIndex()
    {
        $newsList = News::latest('tanggal_publikasi')->latest('id')->paginate(12);
        return view('cms.news.index', compact('newsList'));
    }

    public function newsStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'penulis' => 'nullable|string|max:100',
            'tanggal_publikasi' => 'required|date',
            'ringkasan' => 'nullable|string',
            'konten' => 'required|string',
            'foto_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'foto_url' => 'nullable|string',
            'youtube_url' => 'nullable|string|max:255',
        ]);

        $foto = null;

        if ($request->hasFile('foto_file')) {
            $file = $request->file('foto_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/news'), $filename);
            $foto = asset('uploads/news/' . $filename);
        } elseif ($request->filled('foto_url')) {
            $foto = $request->input('foto_url');
        } else {
            $foto = 'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=800&auto=format&fit=crop&q=80';
        }

        News::create([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'penulis' => $request->penulis ?? auth()->user()->name ?? 'Admin Sekolah',
            'tanggal_publikasi' => $request->tanggal_publikasi,
            'ringkasan' => $request->ringkasan ?: mb_substr(strip_tags($request->konten), 0, 160) . '...',
            'konten' => $request->konten,
            'foto' => $foto,
            'youtube_url' => $request->youtube_url,
            'is_published' => true,
        ]);

        return redirect()->route('cms.news.index')->with('success', 'Berita berhasil dipublikasikan!');
    }

    public function newsUpdate(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'penulis' => 'nullable|string|max:100',
            'tanggal_publikasi' => 'required|date',
            'ringkasan' => 'nullable|string',
            'konten' => 'required|string',
            'foto_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'foto_url' => 'nullable|string',
            'youtube_url' => 'nullable|string|max:255',
        ]);

        $news = News::findOrFail($id);
        $foto = $news->foto;

        if ($request->hasFile('foto_file')) {
            // Hapus file lama jika ada di uploads/news
            if ($news->foto && str_contains($news->foto, 'uploads/news/')) {
                $oldPath = public_path(str_replace(asset(''), '', $news->foto));
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $file = $request->file('foto_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/news'), $filename);
            $foto = asset('uploads/news/' . $filename);
        } elseif ($request->filled('foto_url')) {
            $foto = $request->input('foto_url');
        }

        $news->update([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'penulis' => $request->penulis ?? $news->penulis,
            'tanggal_publikasi' => $request->tanggal_publikasi,
            'ringkasan' => $request->ringkasan ?: mb_substr(strip_tags($request->konten), 0, 160) . '...',
            'konten' => $request->konten,
            'foto' => $foto,
            'youtube_url' => $request->youtube_url,
        ]);

        return redirect()->route('cms.news.index')->with('success', 'Berita berhasil diperbarui!');
    }

    public function newsDestroy($id)
    {
        $news = News::findOrFail($id);

        if ($news->foto && str_contains($news->foto, 'uploads/news/')) {
            $path = public_path(str_replace(asset(''), '', $news->foto));
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $news->delete();

        return redirect()->route('cms.news.index')->with('success', 'Berita berhasil dihapus dari sistem!');
    }

    // === PRESTASI SISWA ===
    public function achievementIndex()
    {
        $achievements = Achievement::latest('tahun')->latest('id')->paginate(12);
        return view('cms.achievements.index', compact('achievements'));
    }

    public function achievementStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'tingkat' => 'required|string|max:100',
            'peringkat' => 'required|string|max:100',
            'nama_siswa' => 'required|string|max:255',
            'kelas' => 'nullable|string|max:100',
            'penyelenggara' => 'nullable|string|max:255',
            'tahun' => 'required|integer|min:2000|max:2099',
            'tanggal_perolehan' => 'nullable|date',
            'foto_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'deskripsi' => 'nullable|string',
        ]);

        $foto = 'https://images.unsplash.com/photo-1577896851231-70ef18881754?w=800&auto=format&fit=crop&q=80';
        if ($request->hasFile('foto_file')) {
            $file = $request->file('foto_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/achievements'), $filename);
            $foto = asset('uploads/achievements/' . $filename);
        }

        Achievement::create([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'tingkat' => $request->tingkat,
            'peringkat' => $request->peringkat,
            'nama_siswa' => $request->nama_siswa,
            'kelas' => $request->kelas,
            'penyelenggara' => $request->penyelenggara,
            'tahun' => $request->tahun,
            'tanggal_perolehan' => $request->tanggal_perolehan ?: date('Y-m-d'),
            'foto' => $foto,
            'deskripsi' => $request->deskripsi,
            'is_featured' => true,
        ]);

        return redirect()->route('cms.achievements.index')->with('success', 'Data prestasi siswa berhasil disimpan!');
    }

    public function achievementUpdate(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'tingkat' => 'required|string|max:100',
            'peringkat' => 'required|string|max:100',
            'nama_siswa' => 'required|string|max:255',
            'kelas' => 'nullable|string|max:100',
            'penyelenggara' => 'nullable|string|max:255',
            'tahun' => 'required|integer|min:2000|max:2099',
            'tanggal_perolehan' => 'nullable|date',
            'foto_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'deskripsi' => 'nullable|string',
        ]);

        $item = Achievement::findOrFail($id);
        $foto = $item->foto;

        if ($request->hasFile('foto_file')) {
            if ($item->foto && str_contains($item->foto, 'uploads/achievements/')) {
                $oldPath = public_path(str_replace(asset(''), '', $item->foto));
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $file = $request->file('foto_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/achievements'), $filename);
            $foto = asset('uploads/achievements/' . $filename);
        }

        $item->update([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'tingkat' => $request->tingkat,
            'peringkat' => $request->peringkat,
            'nama_siswa' => $request->nama_siswa,
            'kelas' => $request->kelas,
            'penyelenggara' => $request->penyelenggara,
            'tahun' => $request->tahun,
            'tanggal_perolehan' => $request->tanggal_perolehan ?: $item->tanggal_perolehan,
            'foto' => $foto,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('cms.achievements.index')->with('success', 'Data prestasi berhasil diperbarui!');
    }

    public function achievementDestroy($id)
    {
        $item = Achievement::findOrFail($id);

        if ($item->foto && str_contains($item->foto, 'uploads/achievements/')) {
            $path = public_path(str_replace(asset(''), '', $item->foto));
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $item->delete();

        return redirect()->route('cms.achievements.index')->with('success', 'Data prestasi berhasil dihapus!');
    }
}
