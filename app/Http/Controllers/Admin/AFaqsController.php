<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\faq;

class AFaqsController extends Controller
{
    public function index()
    {
        $faqs = faq::latest()->get();
        return view('admin.berandas.faq.index', compact('faqs'));
    }

    public function create()
    {
        return view('admin.berandas.faq.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban'    => 'required|string',
        ]);

        faq::create([
            'pertanyaan' => $request->pertanyaan,
            'jawaban'    => $request->jawaban,
        ]);

        return redirect()->route('admin.berandas.faq.index')->with('success', 'FAQ baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $faq = faq::findOrFail($id);
        return view('admin.berandas.faq.edit', compact('faq'));
    }

    public function update(Request $request, $id)
    {
        $faq = faq::findOrFail($id);

        $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban'    => 'required|string',
        ]);

        $faq->update([
            'pertanyaan' => $request->pertanyaan,
            'jawaban'    => $request->jawaban,
        ]);

        return redirect()->route('admin.berandas.faq.index')->with('with', 'FAQ berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $faq = faq::findOrFail($id);
        $faq->delete();

        return redirect()->route('admin.berandas.faq.index')->with('success', 'FAQ berhasil dihapus!');
    }
}
