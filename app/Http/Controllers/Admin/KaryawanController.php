<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\karyawan;
use App\Models\GaleriKaryawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawan = karyawan::all();

        $galeri = GaleriKaryawan::orderBy('id', 'desc')->get();

        return view('admin.tentang.karyawan.index', compact('karyawan', 'galeri'));
    }

    public function create()
    {
        return view('admin.tentang.karyawan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'tim' => 'required|in:CEO,Manajemen,Perancangan dan Desain,Pelaksanaan Proyek,Pemasaran dan Pelayanan,Administrasi dan Keuangan',
            'email' => 'required|email',
            'notelepon' => 'required',
            'alamat' => 'required',
            'deskripsi' => 'required',
            'pengalaman' => 'nullable',
            'instagram' => 'nullable',
            'linkedin' => 'nullable',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('karyawan', 'public');
        }

        karyawan::create([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'tim' => $request->tim,
            'email' => $request->email,
            'notelepon' => $request->notelepon,
            'alamat' => $request->alamat,
            'deskripsi' => $request->deskripsi,
            'pengalaman' => $request->pengalaman ?? '-',
            'instagram' => $request->instagram ?? '-',
            'linkedin' => $request->linkedin ?? '-',
            'foto' => $foto,
        ]);

        return redirect()
            ->route('admin.tentang.karyawan.index')
            ->with('success', 'Karyawan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $karyawan = karyawan::findOrFail($id);

        return view('admin.tentang.karyawan.edit', compact('karyawan'));
    }

    public function update(Request $request, $id)
    {
        $karyawan = karyawan::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'tim' => 'required|in:CEO,Manajemen,Perancangan dan Desain,Pelaksanaan Proyek,Pemasaran dan Pelayanan,Administrasi dan Keuangan',
            'email' => 'required|email',
            'notelepon' => 'required',
            'alamat' => 'required',
            'deskripsi' => 'required',
            'pengalaman' => 'nullable',
            'instagram' => 'nullable',
            'linkedin' => 'nullable',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Update Foto
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('foto')) {

            // Hapus foto lama
            if (
                $karyawan->foto &&
                !str_contains($karyawan->foto, '..') &&
                Storage::disk('public')->exists($karyawan->foto)
            ) {
                Storage::disk('public')->delete($karyawan->foto);
            }

            // Simpan foto baru
            $validated['foto'] = $request->file('foto')->store('karyawan', 'public');
        } else {

            // Jangan mengubah foto lama
            unset($validated['foto']);
        }

        $validated['pengalaman'] = $request->pengalaman ?? '-';
        $validated['instagram'] = $request->instagram ?? '-';
        $validated['linkedin'] = $request->linkedin ?? '-';

        $karyawan->update($validated);

        return redirect()
            ->route('admin.tentang.karyawan.index')
            ->with('success', 'Karyawan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $karyawan = karyawan::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Hapus Foto
        |--------------------------------------------------------------------------
        */

        if (
            $karyawan->foto &&
            !str_contains($karyawan->foto, '..') &&
            Storage::disk('public')->exists($karyawan->foto)
        ) {
            Storage::disk('public')->delete($karyawan->foto);
        }

        /*
        |--------------------------------------------------------------------------
        | Hapus Data Karyawan
        |--------------------------------------------------------------------------
        */

        $karyawan->delete();

        return redirect()
            ->route('admin.tentang.karyawan.index')
            ->with('success', 'Karyawan berhasil dihapus!');
    }
}
