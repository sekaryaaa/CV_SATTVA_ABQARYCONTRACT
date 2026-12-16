<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\komen;
use Illuminate\Http\Request;
use App\Models\Proyek;
use App\Models\Order;
use App\Models\komentar;
use App\Models\Like;

class AdminController extends Controller
{
    public function beranda()
    {
        $totalOrder = Order::count();
        $totalKomen = komen::count();
        $totalProyek = Proyek::count();
        $totalLike = Like::count();

        // PROYEK SELESAI
        $proyekSelesai = Proyek::whereIn('status', [
            'Selesai Dokumen',
            'Serah Terima Kunci',
            'selesai' // untuk antisipasi data lama
        ])->count();


        // PROYEK SEDANG BERJALAN
        $proyekBerjalan = Proyek::whereIn('status', [
            '3D Render & Modeling',
            'Gambar Teknis DED & RAB',
            'Pematangan Lahan & Fondasi',
            'Struktur Utama Bangunan',
            'Finishing & Utilitas',
            'sedang berjalan' // untuk antisipasi data lama
        ])->count();


        // PROYEK PERENCANAAN
        $proyekPerencanaan = Proyek::whereIn('status', [
            'Konsep & Layout',
            'perencanaan' // untuk antisipasi data lama
        ])->count();


        // PROYEK MANDEK
        $proyekMandek = Proyek::whereIn('status', [
            'Proyek Mandek / Stagnan',
            'mandek' // untuk antisipasi data lama
        ])->count();

        // Project stats by category
        $proyekKontruksi = Proyek::where('kategoriproyek', 'Kontruksi')->count();
        $proyekDesain = Proyek::where('kategoriproyek', 'Desain Arsitektur')->count();

        // Order stats by status
        $orderPending = Order::where('status', 'pending')->count();
        $orderDiproses = Order::where('status', 'diproses')->count();
        $orderSelesai = Order::where('status', 'selesai')->count();

        // Recent activity
        $recentOrders = Order::latest()->take(5)->get();
        $recentKomen = komen::with('proyek')->latest()->take(5)->get();

        return view('admin.beranda', compact(
            'totalOrder',
            'totalKomen',
            'totalProyek',
            'totalLike',

            // Statistik Proyek
            'proyekSelesai',
            'proyekBerjalan',
            'proyekPerencanaan',
            'proyekMandek',

            //Kategori Proyek
            'proyekKontruksi',
            'proyekDesain',

            // Statistik Order
            'orderPending',
            'orderDiproses',
            'orderSelesai',

            // Aktivitas Terbaru
            'recentOrders',
            'recentKomen'
        ));
    }

    public function profile()
    {
        return view('admin.profile');
    }

    public function proyek()
    {
        $proyek = Proyek::all();
        return view('admin.proyek', compact('proyek'));
    }

    public function ulasan()
    {
        return view('admin.ulasan');
    }

    public function klien()
    {
        return view('admin.klien');
    }

    public function pengaturan()
    {
        return view('admin.pengaturan');
    }

    public function logout()
    {
        return view('admin.logout');
    }
}
