<?php

namespace App\Http\Controllers;

use App\Models\proyek;
use App\Models\komen;
use App\Models\like;
use App\Models\faqproyek;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class ProyekController extends Controller
{
    public function userIndex()
    {
        $proyek = proyek::select(
            'proyek_id',
            'namaproyek',
            'kategoriproyek',
            'lokasi',
            'status',
            'gambarproyek'
        )

            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('kategoriproyek');

        return view('user.proyek', compact('proyek'));
    }

    public function show($id, Request $request)
    {
        $proyek = proyek::with(['komen.balasan', 'likes', 'karyawan', 'detail', 'galeri'])->findOrFail($id);

        $ip = $request->ip();

        $isLiked = like::where('proyek_id', $id)
                        ->where('ip_address', $ip)
                        ->count() > 0;

        // Ambil rekomendasi proyek sejenis
        $rekomendasi = proyek::where('proyek_id', '!=', $id)
            ->where('kategoriproyek', $proyek->kategoriproyek)
            ->latest()
            ->take(3)
            ->get();

        // Jika kurang dari 3, ambil dari kategori lain
        if ($rekomendasi->count() < 3) {
            $excludeIds = $rekomendasi->pluck('proyek_id')->push($id)->toArray();
            $tambahan = proyek::whereNotIn('proyek_id', $excludeIds)->latest()->take(3 - $rekomendasi->count())->get();
            $rekomendasi = $rekomendasi->concat($tambahan);
        }

        // Ambil FAQ Proyek
        $faqproyek = faqproyek::all();

        return view('user.proyek_detail', compact('proyek', 'isLiked', 'rekomendasi', 'faqproyek'));
    }

    public function komentar()
    {
        return $this->hasMany(komen::class, 'proyek_id');
    }

    public function kontruksi(Request $request)
    {
        $jenis = $request->query('jenis'); // ambil dari URL

        $query = Proyek::where('kategoriproyek', 'Kontruksi');

        if ($jenis) {
            $query->where('jenisproyek', $jenis);
        }

        $proyek = $query->get();

        $listJenis = [
            'Rumah',
            'Kafe',
            'Kantor',
            'Taman',
            'Interior',
            'Lainnya'
        ];

        return view('user.proyek.kontruksi', compact('proyek', 'listJenis', 'jenis'));
    }


    public function desain(Request $request)
    {
        $jenis = $request->query('jenis'); // ambil dari URL

        $query = Proyek::where('kategoriproyek', 'Desain Arsitektur');

        if ($jenis) {
            $query->where('jenisproyek', $jenis);
        }

        $proyek = $query->get();

        $listJenis = [
            'Rumah',
            'Kafe',
            'Kantor',
            'Taman',
            'Interior',
            'Lainnya'
        ];

        return view('user.proyek.desain-arsitektur', compact('proyek', 'listJenis', 'jenis'));
    }

    public function chart()
{
    $proyek = Proyek::select('status')
        ->selectRaw('COUNT(*) as total')
        ->groupBy('status')
        ->get();

    return view('admin.proyek.chart', compact('proyek'));
}


       
}
