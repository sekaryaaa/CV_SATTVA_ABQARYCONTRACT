<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\SloganPerusahaan;

class ASloganperusahaanController extends Controller
{

    public function create()
    {
        return view('admin.berandas.slogan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            'slogan' => 'required|max:255',
            'sub_slogan' => 'required',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072'
        ]);

        $validated['gambar'] = $request
            ->file('gambar')
            ->store('beranda', 'public');

        SloganPerusahaan::create($validated);

        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $sloganperusahaan = SloganPerusahaan::findOrFail($id);

        return view(
            'admin.berandas.slogan.edit',
            compact('sloganperusahaan')
        );
    }

    public function update(Request $request, $id)
    {
        $sloganperusahaan = SloganPerusahaan::findOrFail($id);

        $validated = $request->validate([
            'slogan' => 'required|max:255',
            'sub_slogan' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072'
        ]);

        if ($request->hasFile('gambar')) {
            if (
                $sloganperusahaan->gambar &&
                Storage::disk('public')->exists($sloganperusahaan->gambar)
            ) {
                Storage::disk('public')->delete($sloganperusahaan->gambar);
            }

            $validated['gambar'] = $request
                ->file('gambar')
                ->store('beranda', 'public');
        } else {
            unset($validated['gambar']);
        }

        $sloganperusahaan->update($validated);

        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {

        $sloganperusahaan = SloganPerusahaan::findOrFail($id);

        if (
            $sloganperusahaan->gambar &&
            Storage::disk('public')->exists($sloganperusahaan->gambar)
        ) {
            Storage::disk('public')->delete(
                $sloganperusahaan->gambar
            );
        }

        $sloganperusahaan->delete();

        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
