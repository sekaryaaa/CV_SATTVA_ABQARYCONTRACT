<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\order;
use App\Models\Karyawan;

class OrderController extends Controller
{
    public function create()
    {
        return view('user.konsultasi.index');
    }

    public function index()
    {
        $cs = Karyawan::where('tim', 'Customer Service')->get();

        return view('user.konsultasi.index', compact('cs'));
    }

    // USER KIRIM ORDER
    public function store(Request $request)
    {
        $request->validate([
            'nama'            => 'required|string|max:100',
            'email'           => 'required|email',
            'notelepon'       => 'required',
            'kategori'        => 'required|string',
            'jenis'           => 'required|string',
            'tingkat_urgensi' => 'required|in:Low,Medium,High',
        ]);

        order::create([
            'nama'            => $request->nama,
            'email'           => $request->email,
            'notelepon'       => $request->notelepon,
            'kategori'        => $request->kategori,
            'jenis'           => $request->jenis,
            'tingkat_urgensi' => $request->tingkat_urgensi,
        ]);

        return back()->with('success', 'Terima kasih! Permintaan order jasa Anda berhasil dikirim. Tim CV SATTVA akan segera menghubungi Anda.');
    }
}
