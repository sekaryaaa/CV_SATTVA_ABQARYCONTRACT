@extends('layouts.admin')

@section('title', 'Edit FAQ Proyek - CV SATTVA')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h2 class="text-2xl font-bold text-[#3C2922]">Edit FAQ Proyek</h2>
        <p class="text-xs text-gray-400">Modifikasi isi pertanyaan atau jawaban yang sudah ada.</p>
    </div>
    <a href="{{ route('admin.faqproyek.index') }}"
        class="px-4 py-2 bg-gray-600 text-white rounded-md text-sm hover:bg-gray-700 transition">
        ← Kembali
    </a>
</div>

<form action="{{ route('admin.faqproyek.update', $faqproyek->id) }}" method="POST" class="bg-white p-8 rounded-lg shadow-sm space-y-6 max-w-3xl border border-gray-100">
    @csrf
    @method('PUT')

    {{-- Kolom Pertanyaan --}}
    <div>
        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Pertanyaan</label>
        <input type="text" name="pertanyaan" value="{{ old('pertanyaan', $faqproyek->pertanyaan) }}" class="w-full border border-gray-200 rounded-md p-3 text-sm focus:ring-2 focus:ring-[#3C2922]/20 outline-none focus:border-[#3C2922]" required>
        @error('pertanyaan') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
    </div>

    {{-- Kolom Jawaban --}}
    <div>
        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Jawaban</label>
        <textarea name="jawaban" rows="6" class="w-full border border-gray-200 rounded-md p-3 text-sm focus:ring-2 focus:ring-[#3C2922]/20 outline-none focus:border-[#3C2922]" required>{{ old('jawaban', $faqproyek->jawaban) }}</textarea>
        @error('jawaban') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
    </div>

    {{-- Tombol Aksi --}}
    <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
        <a href="{{ route('admin.faqproyek.index') }}" class="px-5 py-2.5 bg-gray-500 text-white rounded-md text-sm transition hover:bg-gray-600 font-semibold">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-[#3C2922] hover:bg-[#C8A165] hover:text-[#3C2922] text-white font-bold rounded-md text-sm transition">Perbarui FAQ</button>
    </div>
</form>
@endsection