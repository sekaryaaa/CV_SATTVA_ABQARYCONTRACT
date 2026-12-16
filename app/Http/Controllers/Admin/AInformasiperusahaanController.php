<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InformasiPerusahaan;

class AInformasiperusahaanController extends Controller
{

    public function create()
    {
        return view('admin.berandas.informasi.create');
    }

    /**
     * Simpan informasi perusahaan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'required',
        ]);

        InformasiPerusahaan::create([
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
        ]);

        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'Informasi perusahaan berhasil ditambahkan.');
    }

    /**
     * Form edit informasi perusahaan
     */
    public function edit($id)
    {
        $informasi = InformasiPerusahaan::findOrFail($id);

        return view(
            'admin.berandas.informasi.edit',
            compact('informasi')
        );
    }

    /**
     * Update informasi perusahaan
     */
    public function update(Request $request, $id)
    {
        $informasi = InformasiPerusahaan::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'required',
        ]);

        $informasi->update([
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
        ]);

        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'Informasi perusahaan berhasil diperbarui.');
    }

    /**
     * Hapus informasi perusahaan
     */
    public function destroy($id)
    {
        $informasi = InformasiPerusahaan::findOrFail($id);

        $informasi->delete();

        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'Informasi perusahaan berhasil dihapus.');
    }
}
