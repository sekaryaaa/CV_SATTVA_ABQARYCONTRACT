<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\kontak;

class AKontakController extends Controller
{
    /**
     * Menampilkan daftar kontak.
     */
    public function index()
    {
        $kontak = kontak::all();
        return view('admin.kontak.index', compact('kontak'));
    }

    /**
     * Membuka form tambah data kontak baru.
     */
    public function create()
    {
        return view('admin.kontak.create');
    }

    /**
     * Memproses penyimpanan data kontak baru.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Data secara Ketat
        $request->validate([
            'kantor'    => 'required|string|max:255',
            'notelepon' => 'required|string|max:50',
            'email'     => 'required|email|max:255',
            'linkwa'    => 'nullable|string', // Diubah ke string untuk mengantisipasi jika DB sudah diubah ke varchar/text
            'linkgmaps' => 'nullable|string',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'fotoqr'    => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
        ]);

        // Inisialisasi awal untuk mencegah eror 'undefined variable' jika form foto kosong
        $fotoPath = null;
        $fotoQrPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('kontak', 'public');
        }

        if ($request->hasFile('fotoqr')) {
            $fotoQrPath = $request->file('fotoqr')->store('kontak', 'public');
        }

        // 2. Simpan ke database dengan mapping yang benar
        kontak::create([
            'kantor'    => $request->kantor,
            'notelepon' => $request->notelepon,
            'email'     => $request->email,
            'foto'      => $fotoPath,
            'linkwa'    => $request->linkwa,
            'linkmaps'  => $request->linkgmaps, // Memasukkan input name='linkgmaps' ke kolom 'linkmaps'
            'fotoqr'    => $fotoQrPath,
        ]);

        return redirect()->route('kontak.index')
            ->with('success', 'Informasi Kontak baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit data kontak.
     */
    public function edit($id)
    {
        $kontak = kontak::findOrFail($id);
        return view('admin.kontak.edit', compact('kontak'));
    }

    /**
     * Memproses pembaruan data kontak (Update).
     */
    public function update(Request $request, $id)
    {
        $kontak = kontak::findOrFail($id);

        $validated = $request->validate([
            'kantor'    => 'required|string|max:255',
            'notelepon' => 'required|string|max:50',
            'email'     => 'required|email|max:255',
            'linkwa'    => 'nullable|string',
            'linkgmaps' => 'nullable|string',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'fotoqr'    => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
        ]);

        // Menyinkronkan input linkgmaps form ke kolom linkmaps tabel database
        $validated['linkmaps'] = $request->linkgmaps;
        unset($validated['linkgmaps']); // Buang key temporary agar tidak bentrok saat update

        if ($request->hasFile('foto')) {
            if ($kontak->foto && Storage::disk('public')->exists($kontak->foto)) {
                Storage::disk('public')->delete($kontak->foto);
            }
            $validated['foto'] = $request->file('foto')->store('kontak', 'public');
        } else {
            unset($validated['foto']);
        }

        if ($request->hasFile('fotoqr')) {
            if ($kontak->fotoqr && Storage::disk('public')->exists($kontak->fotoqr)) {
                Storage::disk('public')->delete($kontak->fotoqr);
            }
            $validated['fotoqr'] = $request->file('fotoqr')->store('kontak', 'public');
        } else {
            unset($validated['fotoqr']);
        }

        $kontak->update($validated);

        return redirect()->route('kontak.index')
            ->with('success', 'Informasi Kontak berhasil diperbarui!');
    }

    /**
     * Menghapus data kontak beserta aset fotonya dari storage.
     */
    public function destroy($id)
    {
        $kontak = kontak::findOrFail($id);

        if ($kontak->foto && Storage::disk('public')->exists($kontak->foto)) {
            Storage::disk('public')->delete($kontak->foto);
        }

        if ($kontak->fotoqr && Storage::disk('public')->exists($kontak->fotoqr)) {
            Storage::disk('public')->delete($kontak->fotoqr);
        }

        $kontak->delete();

        return redirect()->route('kontak.index')
            ->with('success', 'Data Kontak berhasil dibersihkan dari sistem!');
    }
}
