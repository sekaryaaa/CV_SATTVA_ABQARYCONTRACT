@extends('layouts.admin')

@section('title', 'Tambah Proses Kerja Baru')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-[#3C2922]">Tambah Proses Kerja Baru</h2>
    <p class="text-xs text-gray-400">Tulis Proses kerja Perusahaan..</p>
</div>

{{-- Form action diarahkan ke .store dengan method POST --}}
<form action="{{ route('admin.berandas.proseskerja.store') }}" method="POST" class="bg-white p-8 rounded-xl shadow space-y-6 max-w-3xl">
    @csrf

    <div>
        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Nama Step</label>
        <input type="text" name="nomor_step" value="{{ old('nomor_step') }}" placeholder="Contoh : Step 1"
            class="w-full border border-gray-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-[#3C2922]/20 outline-none" required>
        @error('nomor_step') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Judul</label>
        <textarea name="judul" rows="6" placeholder="Contoh: Konsultasi"
            class="w-full border border-gray-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-[#3C2922]/20 outline-none"
            required>{{ old('judul') }}</textarea>
        @error('judul') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Deskripsi</label>
        <textarea name="deskripsi" rows="6" placeholder="Contoh: Kami memahami kebutuhan, keingina dan konsep awal yang Anda inginkan untuk Proyek.."
            class="w-full border border-gray-200 rounded-lg p-3 text-sm focus:ring-2 focus:ring-[#3C2922]/20 outline-none"
            required>{{ old('deskripsi') }}</textarea>
        @error('deskripsi') <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span> @enderror
    </div>

    <div class="flex justify-end gap-2 pt-4 border-t">
        {{-- Tombol Batal --}}
        <a href="{{ route('admin.berandas.proseskerja.index') }}" class="px-5 py-2.5 bg-gray-500 text-white rounded-lg text-sm transition hover:bg-gray-600">Batal</a>
        <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-lg text-sm transition hover:bg-blue-700">Simpan Proses Kerja</button>
    </div>
</form>
@endsection