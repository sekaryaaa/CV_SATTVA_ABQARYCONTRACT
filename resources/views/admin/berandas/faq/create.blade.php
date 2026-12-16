@extends('layouts.admin')

@section('title', 'Tambah FAQ Baru')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-[#3C2922]">Tambah FAQ Baru</h2>
    <p class="text-xs text-gray-400">Tulis pertanyaan umum seputar konstruksi/desain beserta jawabannya.</p>
</div>

{{-- Form action diarahkan ke .store dengan method POST --}}
<form action="{{ route('admin.berandas.faq.store') }}" method="POST" class="bg-white p-8 rounded-xl shadow space-y-6 max-w-3xl">
    @csrf

    <div>
        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Pertanyaan</label>
        <input type="text" name="pertanyaan" value="{{ old('pertanyaan') }}" placeholder="Contoh: Apakah CV SATTVA memberikan masa garansi bangunan?" class="w-full border border-gray-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-[#3C2922]/20 outline-none" required>
        @error('pertanyaan') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Jawaban</label>
        <textarea name="jawaban" rows="6" placeholder="Tulis penjelasan mendalam dari pertanyaan di atas secara informatif..." class="w-full border border-gray-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-[#3C2922]/20 outline-none" required>{{ old('jawaban') }}</textarea>
        @error('jawaban') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
    </div>

    <div class="flex justify-end gap-2 pt-4 border-t">
        {{-- Tombol Batal --}}
        <a href="{{ route('admin.berandas.faq.index') }}" class="px-5 py-2.5 bg-gray-500 text-white rounded-lg text-sm transition hover:bg-gray-600">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-lg text-sm transition hover:bg-blue-700">Simpan FAQ</button>
    </div>
</form>
@endsection