<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\penghargaan;

class PenghargaanController extends Controller
{
    public function index()
    {
        $penghargaan = penghargaan::all();
        return view('admin.tentang.penghargaan.index', compact('penghargaan'));
    }

    public function create()
    {
        return view('admin.tentang.penghargaan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'tahun' => 'required',
            'deskripsi' => 'required',
            'foto' => 'nullable|array', // Diubah menjadi array
            'foto.*' => 'image|mimes:jpeg,png,jpg,svg|max:2048', // Validasi tiap file di dalam array
        ]);

        $daftarFoto = [];
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $file) {
                // Simpan satu per satu ke folder penghargaan
                $daftarFoto[] = $file->store('penghargaan', 'public');
            }
        }

        penghargaan::create([
            'nama' => $request->nama,
            'tahun' => $request->tahun,
            'deskripsi' => $request->deskripsi,
            'foto' => !empty($daftarFoto) ? $daftarFoto : null, // Disimpan sebagai array (otomatis jadi JSON)
        ]);

        return redirect()->route('admin.tentang.penghargaan.index')
            ->with('success', 'Penghargaan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $penghargaan = penghargaan::findOrFail($id);
        return view('admin.tentang.penghargaan.edit', compact('penghargaan'));
    }

    public function update(Request $request, $id)
    {
        $penghargaan = penghargaan::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'tahun' => 'required',
            'deskripsi' => 'required',
            'foto' => 'nullable|array',
            'foto.*' => 'image|mimes:jpeg,png,jpg,svg|max:2048',
        ]);

        // Ambil daftar foto lama yang sudah ada di database (jika ada)
        $daftarFoto = $penghargaan->foto ?? [];

        if ($request->hasFile('foto')) {
            // OPSI: Hapus semua foto lama jika admin mengunggah kumpulan foto baru secara total
            if (!empty($penghargaan->foto)) {
                foreach ($penghargaan->foto as $fotoLama) {
                    if (Storage::disk('public')->exists($fotoLama)) {
                        Storage::disk('public')->delete($fotoLama);
                    }
                }
                $daftarFoto = []; // Reset array setelah dihapus fisik
            }

            // Simpan foto-foto baru
            foreach ($request->file('foto') as $file) {
                $daftarFoto[] = $file->store('penghargaan', 'public');
            }
        }

        $penghargaan->update([
            'nama' => $request->nama,
            'tahun' => $request->tahun,
            'deskripsi' => $request->deskripsi,
            'foto' => $daftarFoto,
        ]);

        return redirect()->route('admin.tentang.penghargaan.index')
            ->with('success', 'Penghargaan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $penghargaan = penghargaan::findOrFail($id);

        // Hapus semua file foto yang terdaftar di dalam array JSON
        if (!empty($penghargaan->foto)) {
            foreach ($penghargaan->foto as $pathFoto) {
                if (Storage::disk('public')->exists($pathFoto)) {
                    Storage::disk('public')->delete($pathFoto);
                }
            }
        }

        $penghargaan->delete();

        return redirect()->route('admin.tentang.penghargaan.index')
            ->with('success', 'Penghargaan berhasil dihapus!');
    }
}
