<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Testimoni;

class ATestimoniController extends Controller
{
    public function create()
    {
        return view('admin.berandas.testimoni.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);


        if ($request->hasFile('gambar')) {

            $validated['gambar'] = $request
                ->file('gambar')
                ->store('beranda', 'public');
        }


        Testimoni::create($validated);


        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'Testimoni berhasil ditambahkan.');
    }


    public function edit($id)
    {
        $testimoni = testimoni::findOrFail($id);

        return view(
            'admin.berandas.testimoni.edit',
            compact('testimoni')
        );
    }


    public function update(Request $request, $id)
    {
        $testimoni = testimoni::findOrFail($id);


        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);


        // Jika upload gambar baru
        if ($request->hasFile('gambar')) {

            // Hapus gambar lama
            if (
                $testimoni->gambar &&
                Storage::disk('public')->exists($testimoni->gambar)
            ) {

                Storage::disk('public')->delete(
                    $testimoni->gambar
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


        $testimoni->update($validated);


        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'testimoni berhasil diperbarui.');
    }


    public function destroy($id)
    {
        $testimoni = testimoni::findOrFail($id);

        if (
            $testimoni->gambar &&
            Storage::disk('public')->exists($testimoni->gambar)
        ) {

            Storage::disk('public')->delete(
                $testimoni->gambar
            );
        }

        $testimoni->delete();

        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'testimoni berhasil dihapus.');
    }
}
