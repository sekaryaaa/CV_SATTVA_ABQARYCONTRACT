<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Layanan;

class ALayananController extends Controller
{
    public function create()
    {
        return view('admin.berandas.layanan.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);


        if ($request->hasFile('gambar')) {

            $validated['gambar'] = $request
                ->file('gambar')
                ->store('beranda', 'public');
        }


        Layanan::create($validated);


        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }


    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);

        return view(
            'admin.berandas.layanan.edit',
            compact('layanan')
        );
    }


    public function update(Request $request, $id)
    {
        $layanan = Layanan::findOrFail($id);


        $validated = $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);


        // Jika upload gambar baru
        if ($request->hasFile('gambar')) {

            // Hapus gambar lama
            if (
                $layanan->gambar &&
                Storage::disk('public')->exists($layanan->gambar)
            ) {

                Storage::disk('public')->delete(
                    $layanan->gambar
                );
            }


            // Simpan gambar baru
            $validated['gambar'] = $request
                ->file('gambar')
                ->store('beranda', 'public');
        } else {

            // Jangan ubah gambar lama
            unset($validated['gambar']);
        }


        $layanan->update($validated);


        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }


    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);


        if (
            $layanan->gambar &&
            Storage::disk('public')->exists($layanan->gambar)
        ) {

            Storage::disk('public')->delete(
                $layanan->gambar
            );
        }


        $layanan->delete();


        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
