<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProsesKerja;

class AProseskerjaController extends Controller
{
    public function index()
    {
        $proseskerja = ProsesKerja::latest()->get();
        return view('admin.berandas.proseskerja.index', compact('proseskerja'));
    }

    public function create()
    {
        return view('admin.berandas.proseskerja.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_step' => 'required|string|max:255',
            'judul'    => 'required|string',
            'deskripsi' => 'required|string',
        ]);

        ProsesKerja::create([
            'nomor_step' => $request->nomor_step,
            'judul'    => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.berandas.proseskerja.index')->with('success', 'Proses Kerja baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $proseskerja = ProsesKerja::findOrFail($id);
        return view('admin.berandas.proseskerja.edit', compact('proseskerja'));
    }

    public function update(Request $request, $id)
    {
        $proseskerja = ProsesKerja::findOrFail($id);

        $request->validate([
            'nomor_step' => 'required|string|max:255',
            'judul'    => 'required|string',
            'deskripsi'    => 'required|string',
        ]);

        $proseskerja->update([
            'nomor_step' => $request->nomor_step,
            'judul'    => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.berandas.proseskerja.index')->with('success', 'Proses Kerja berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $proseskerja = ProsesKerja::findOrFail($id);
        $proseskerja->delete();

        return redirect()->route('admin.berandas.proseskerja.index')->with('success', 'Prises Kerja berhasil dihapus!');
    }
}
