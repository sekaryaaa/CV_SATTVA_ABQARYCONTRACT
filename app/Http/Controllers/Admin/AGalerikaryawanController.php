<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GaleriKaryawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AGaleriKaryawanController extends Controller
{
    /**
     * Form tambah foto galeri
     */
    public function create()
    {
        return view('admin.tentang.karyawan.galeri.create');
    }

    /**
     * Simpan foto galeri
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori' => 'required|in:Foto Utama,Foto Kegiatan',
            'foto' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Jika foto baru menjadi Foto Utama
        |--------------------------------------------------------------------------
        | Foto utama sebelumnya diubah menjadi Foto Kegiatan.
        |--------------------------------------------------------------------------
        */

        if ($request->kategori === 'Foto Utama') {
            GaleriKaryawan::where('kategori', 'Foto Utama')
                ->update([
                    'kategori' => 'Foto Kegiatan'
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Upload Foto
        |--------------------------------------------------------------------------
        */

        $foto = $request->file('foto')->store(
            'galeri-karyawan',
            'public'
        );

        /*
        |--------------------------------------------------------------------------
        | Simpan Data
        |--------------------------------------------------------------------------
        */

        GaleriKaryawan::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori,
            'foto' => $foto,
        ]);

        return redirect()
            ->route('admin.tentang.karyawan.index')
            ->with('success', 'Foto galeri berhasil ditambahkan!');
    }

    /**
     * Form edit foto galeri
     */
    public function edit($id)
    {
        $galeri = GaleriKaryawan::findOrFail($id);

        return view(
            'admin.tentang.karyawan.galeri.edit',
            compact('galeri')
        );
    }

    /**
     * Update foto galeri
     */
    public function update(Request $request, $id)
    {
        $galeri = GaleriKaryawan::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'kategori' => 'required|in:Foto Utama,Foto Kegiatan',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Jika foto dijadikan Foto Utama
        |--------------------------------------------------------------------------
        */

        if ($request->kategori === 'Foto Utama') {
            GaleriKaryawan::where('id', '!=', $galeri->id)
                ->where('kategori', 'Foto Utama')
                ->update([
                    'kategori' => 'Foto Kegiatan'
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Jika upload foto baru
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('foto')) {

            // Hapus foto lama
            if (
                $galeri->foto &&
                !str_contains($galeri->foto, '..') &&
                Storage::disk('public')->exists($galeri->foto)
            ) {
                Storage::disk('public')->delete($galeri->foto);
            }

            // Simpan foto baru
            $validated['foto'] = $request->file('foto')->store(
                'galeri-karyawan',
                'public'
            );
        } else {
            // Pertahankan foto lama
            unset($validated['foto']);
        }

        /*
        |--------------------------------------------------------------------------
        | Update Data
        |--------------------------------------------------------------------------
        */

        $galeri->update($validated);

        return redirect()
            ->route('admin.tentang.karyawan.index')
            ->with('success', 'Foto galeri berhasil diperbarui!');
    }

    /**
     * Hapus foto galeri
     */
    public function destroy($id)
    {
        $galeri = GaleriKaryawan::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Hapus file foto
        |--------------------------------------------------------------------------
        */

        if (
            $galeri->foto &&
            !str_contains($galeri->foto, '..') &&
            Storage::disk('public')->exists($galeri->foto)
        ) {
            Storage::disk('public')->delete($galeri->foto);
        }

        /*
        |--------------------------------------------------------------------------
        | Hapus data database
        |--------------------------------------------------------------------------
        */

        $galeri->delete();

        return redirect()
            ->route('admin.tentang.karyawan.index')
            ->with('success', 'Foto galeri berhasil dihapus!');
    }
}
