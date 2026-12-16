<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\perusahaan;
use App\Models\karyawan;
use App\Models\penghargaan;
use App\Models\layanan;
use App\Models\GaleriKaryawan;

class TentangController extends Controller
{
    // untuk USER
    public function perusahaan()
    {

        $data = perusahaan::first();
        $layanan = layanan::all();

        return view('user.tentang.perusahaan', compact('data', 'layanan'));
    }

    public function tim()
    {
        // Ambil satu data CEO
        $CEO = karyawan::where('tim', 'CEO')->first();

        // Ambil semua karyawan selain CEO
        $karyawan = karyawan::where('tim', '!=', 'CEO')->get();

        // Ambil satu foto dengan kategori Foto Utama
        $fotoUtama = GaleriKaryawan::where('kategori', 'Foto Utama')
            ->first();

        // Ambil semua foto dengan kategori Foto Kegiatan
        $fotoKegiatan = GaleriKaryawan::where('kategori', 'Foto Kegiatan')
            ->get();

        return view('user.tentang.tim', compact(
            'CEO',
            'karyawan',
            'fotoUtama',
            'fotoKegiatan'
        ));
    }

    public function penghargaan()
    {

        $penghargaan = penghargaan::orderBy('tahun', 'ASC')->get();
        return view('user.tentang.penghargaan', compact('penghargaan'));
    }
}
