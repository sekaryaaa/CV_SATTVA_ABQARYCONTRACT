<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Klien;
use Illuminate\Support\Facades\Storage;

class AKlienController extends Controller
{
    public function index()
    {
        $klien = Klien::latest()->get();

        return view(
            'admin.berandas.klien.index',
            compact('klien')
        );
    }


    public function create()
    {
        return view('admin.berandas.klien.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'logo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);


        // Upload logo
        $logo = $request->file('logo')->store(
            'klien',
            'public'
        );


        // Simpan ke database
        Klien::create([
            'nama' => $request->nama,
            'logo' => $logo,
        ]);


        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'Klien berhasil ditambahkan!');
    }


    public function edit($id)
    {
        $klien = Klien::findOrFail($id);

        return view(
            'admin.berandas.klien.edit',
            compact('klien')
        );
    }


    public function update(Request $request, $id)
    {
        $klien = Klien::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);


        $data = [
            'nama' => $request->nama,
        ];


        // Kalau upload logo baru
        if ($request->hasFile('logo')) {

            // Hapus logo lama
            if ($klien->logo) {
                Storage::disk('public')->delete($klien->logo);
            }

            // Simpan logo baru
            $data['logo'] = $request->file('logo')->store(
                'klien',
                'public'
            );
        }


        $klien->update($data);


        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'Klien berhasil diperbarui!');
    }


    public function destroy($id)
    {
        $klien = Klien::findOrFail($id);


        if ($klien->logo) {
            Storage::disk('public')->delete($klien->logo);
        }


        $klien->delete();


        return redirect()
            ->route('admin.berandas.index')
            ->with('success', 'Klien berhasil dihapus!');
    }
}
