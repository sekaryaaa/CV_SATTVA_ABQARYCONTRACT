<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berandas;
use App\Models\Proyek;
use App\Models\InformasiPerusahaan;
use App\Models\SloganPerusahaan;
use App\Models\Statistik;
use App\Models\Layanan;
use App\Models\ProsesKerja;
use App\Models\Testimoni;
use App\Models\Klien;

class BerandaController extends Controller
{
    public function beranda()
    {
        $beranda = Berandas::first();
        $proyek_pilihan = Proyek::latest()->take(3)->get();
        $faqs = \App\Models\faq::all();
        $perusahaan = \App\Models\perusahaan::first();
        $informasiperusahaan = InformasiPerusahaan::all();
        $sloganperusahaan = SloganPerusahaan::first();
        $statistik = Statistik::all();
        $layanan = Layanan::all();
        $proseskerja = ProsesKerja::all();
        $testimoni = Testimoni::all();
        $klien = Klien::all();


        return view(
            'user.beranda',
            compact(
                'beranda',
                'proyek_pilihan',
                'faqs',
                'perusahaan',
                'informasiperusahaan',
                'sloganperusahaan',
                'statistik',
                'layanan',
                'proseskerja',
                'testimoni',
                'klien'
            )
        );
    }

    public function tentang()
    {
        return view('user.tentang');
    }

    public function kontak()
    {
        return view('user.kontak');
    }

    public function proyek()
    {
        return view('user.proyek');
    }

    public function ulasan()
    {
        return view('user.ulasan');
    }
}
