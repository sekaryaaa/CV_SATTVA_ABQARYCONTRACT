<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Berandas;
use App\Models\InformasiPerusahaan;
use App\Models\SloganPerusahaan;
use App\Models\Layanan;
use App\Models\Statistik;
use App\Models\Testimoni;
use App\Models\Klien;

class ABerandasController extends Controller
{
    public function index()
    {
        $berandas = Berandas::all();
        $informasiperusahaan = InformasiPerusahaan::all();
        $sloganperusahaan = SloganPerusahaan::all();
        $layanan = Layanan::all();
        $statistik = Statistik::all();
        $testimoni = Testimoni::all();
        $klien = KLien::all();

        return view(
            'admin.berandas.index',
            compact('berandas', 'informasiperusahaan', 'sloganperusahaan', 'layanan', 'statistik', 'testimoni', 'klien')
        );
    }

    public function create()
    {
        return view('admin.berandas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            'slogan_utama' => 'required|max:255',
            'sub_slogan' => 'required',
            'gambar_hero' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072'
        ]);

        $validated['gambar_hero'] = $request
            ->file('gambar_hero')
            ->store('beranda', 'public');

        Berandas::create($validated);

        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $berandas = Berandas::findOrFail($id);

        return view(
            'admin.berandas.edit',
            compact('berandas')
        );
    }

    public function update(Request $request, $id)
    {
        $berandas = Berandas::findOrFail($id);

        $validated = $request->validate([
            'slogan_utama' => 'required|max:255',
            'sub_slogan' => 'required',
            'gambar_hero' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072'
        ]);

        if ($request->hasFile('gambar_hero')) {
            if (
                $berandas->gambar_hero &&
                Storage::disk('public')->exists($berandas->gambar_hero)
            ) {
                Storage::disk('public')->delete($berandas->gambar_hero);
            }

            $validated['gambar_hero'] = $request
                ->file('gambar_hero')
                ->store('beranda', 'public');
        } else {
            unset($validated['gambar_hero']);
        }

        $berandas->update($validated);

        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {

        $berandas = Berandas::findOrFail($id);

        if (
            $berandas->gambar_hero &&
            Storage::disk('public')->exists($berandas->gambar_hero)
        ) {
            Storage::disk('public')->delete(
                $berandas->gambar_hero
            );
        }

        $berandas->delete();

        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
