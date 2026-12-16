@extends('layouts.admin')

@section('title', 'Tambah Informasi Perusahaan')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold text-[#3C2922]">
        Tambah Informasi Utama
    </h2>

    <p class="text-xs text-gray-400">
        Tambahkan informasi singkat mengenai perusahaan.
    </p>
</div>

<form
    action="{{ route('admin.berandas.informasi.store') }}"
    method="POST"
    class="bg-white p-8 rounded-xl shadow space-y-6 max-w-3xl">

    @csrf

    {{-- JUDUL --}}
    <div>

        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">
            Judul
        </label>

        <input
            type="text"
            name="judul"
            value="{{ old('judul') }}"
            placeholder="Contoh: Berpengalaman Lebih Dari 10 Tahun"
            class="w-full border border-gray-200 rounded-lg p-3 text-sm outline-none"
            required>

        @error('judul')
        <span class="text-xs text-red-500 mt-1 block">
            {{ $message }}
        </span>
        @enderror

    </div>


    {{-- DESKRIPSI --}}
    <div>

        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">
            Deskripsi
        </label>

        <textarea
            name="deskripsi"
            rows="6"
            placeholder="Tulis penjelasan mengenai perusahaan..."
            class="w-full border border-gray-200 rounded-lg p-3 text-sm outline-none"
            required>{{ old('deskripsi') }}</textarea>

        @error('deskripsi')
        <span class="text-xs text-red-500 mt-1 block">
            {{ $message }}
        </span>
        @enderror

    </div>


    {{-- BUTTON --}}
    <div class="flex justify-end gap-2 pt-4 border-t">

        <a
            href="{{ route('admin.berandas.index') }}"
            class="px-5 py-2.5 bg-gray-500 text-white rounded-lg text-sm">
            Batal
        </a>

        <button
            type="submit"
            class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-lg text-sm">
            Simpan Informasi
        </button>

    </div>

</form>

@endsection