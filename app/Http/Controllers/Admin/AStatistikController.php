<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Statistik;

class AStatistikController extends Controller
{

    public function create()
    {
        return view('admin.berandas.statistik.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nilai'    => 'required|string',
        ]);

        Statistik::create([
            'nama' => $request->nama,
            'nilai' => $request->nilai,
        ]);

        return redirect()->route('admin.berandas.index')->with('success', 'Statistik baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $statistik = Statistik::findOrFail($id);
        return view('admin.berandas.statistik.edit', compact('statistik'));
    }

    public function update(Request $request, $id)
    {
        $statistik = Statistik::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'nilai'    => 'required|string',
        ]);

        $statistik->update([
            'nama' => $request->nama,
            'nilai'    => $request->nilai,
        ]);

        return redirect()->route('admin.berandas.index')->with('success', 'Statistik berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $statistik = Statistik::findOrFail($id);
        $statistik->delete();

        return redirect()->route('admin.berandas.index')->with('success', 'Statistik berhasil dihapus!');
    }
}
