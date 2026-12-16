<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\faqproyek;

class AFaqproyekController extends Controller
{
    public function index()
    {
        $faqproyek = faqproyek::latest()->get();
        return view('admin.faqproyek.index', compact('faqproyek'));
    }

    public function create()
    {
        return view('admin.faqproyek.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban'    => 'required|string',
        ]);

        faqproyek::create([
            'pertanyaan' => $request->pertanyaan,
            'jawaban'    => $request->jawaban,
        ]);

        return redirect()->route('admin.faqproyek.index')->with('success', 'FAQ baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $faqproyek = faqproyek::findOrFail($id);
        return view('admin.faqproyek.edit', compact('faqproyek'));
    }

    public function update(Request $request, $id)
    {
        $faqproyek = faqproyek::findOrFail($id);

        $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban'    => 'required|string',
        ]);

        $faqproyek->update([
            'pertanyaan' => $request->pertanyaan,
            'jawaban'    => $request->jawaban,
        ]);

        return redirect()->route('admin.faqproyek.index')->with('success', 'FAQ berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $faqproyek = faqproyek::findOrFail($id);
        $faqproyek->delete();

        return redirect()->route('admin.faqproyek.index')->with('success', 'FAQ berhasil dihapus!');
    }
}
