<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\perusahaan;

class PerusahaanController extends Controller
{
    public function index()
    {
        $perusahaan = perusahaan::all();
        return view('admin.tentang.perusahaan.index', compact('perusahaan'));
    }

    public function create()
    {
        return view('admin.tentang.perusahaan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'visimisi' => 'required',
            'sejarah' => 'required',
            'maknalogo' => 'required',
            'layanan' => 'required|array|min:3',
            'layanan.*.judul' => 'required|string|max:255',
            'layanan.*.deskripsi' => 'required|string',
            'layanan.*.icon' => 'required|string|max:255',
            'foto_sejarah' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'foto_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $fotoSejarah = null;
        $fotoLogo = null;

        if ($request->hasFile('foto_sejarah')) {
            $fotoSejarah = $request->file('foto_sejarah')->store('perusahaan', 'public');
        }

        if ($request->hasFile('foto_logo')) {
            $fotoLogo = $request->file('foto_logo')->store('perusahaan', 'public');
        }

        perusahaan::create([
            'visimisi' => $request->visimisi,
            'sejarah' => $request->sejarah,
            'maknalogo' => $request->maknalogo,
            'layanan' => $request->layanan,
            'foto_sejarah' => $fotoSejarah,
            'foto_logo' => $fotoLogo,
        ]);

        return redirect()->route('admin.tentang.perusahaan.index')
            ->with('success', 'Perusahaan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $perusahaan = perusahaan::find($id);
        return view('admin.tentang.perusahaan.edit', compact('perusahaan'));
    }

    public function update(Request $request, $id)
    {
        $perusahaan = perusahaan::findOrFail($id);

        $validated = $request->validate([
            'visimisi' => 'required',
            'sejarah' => 'required',
            'maknalogo' => 'required',
            'layanan' => 'required|array|min:3',
            'layanan.*.judul' => 'required|string|max:255',
            'layanan.*.deskripsi' => 'required|string',
            'layanan.*.icon' => 'required|string|max:255',
            'foto_sejarah' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
            'foto_logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
        ]);

        if ($request->hasFile('foto_sejarah')) {
            if ($perusahaan->foto_sejarah && Storage::disk('public')->exists($perusahaan->foto_sejarah)) {
                Storage::disk('public')->delete($perusahaan->foto_sejarah);
            }
            $validated['foto_sejarah'] = $request->file('foto_sejarah')->store('perusahaan', 'public');
        } else {
            unset($validated['foto_sejarah']);
        }

        if ($request->hasFile('foto_logo')) {
            if ($perusahaan->foto_logo && Storage::disk('public')->exists($perusahaan->foto_logo)) {
                Storage::disk('public')->delete($perusahaan->foto_logo);
            }
            $validated['foto_logo'] = $request->file('foto_logo')->store('perusahaan', 'public');
        } else {
            unset($validated['foto_logo']);
        }

        $perusahaan->update($validated);

        return redirect()->route('admin.tentang.perusahaan.index')
            ->with('success', 'Perusahaan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $perusahaan = perusahaan::find($id);

        if ($perusahaan->foto_sejarah && Storage::disk('public')->exists($perusahaan->foto_sejarah)) {
            Storage::disk('public')->delete($perusahaan->foto_sejarah);
        }

        if ($perusahaan->foto_logo && Storage::disk('public')->exists($perusahaan->foto_logo)) {
            Storage::disk('public')->delete($perusahaan->foto_logo);
        }

        // KOREKSI 3: Mengubah update() menjadi delete() agar data benar-benar terhapus
        $perusahaan->delete();

        return redirect()->route('admin.tentang.perusahaan.index')
            ->with('success', 'Perusahaan berhasil dihapus!');
    }
}
