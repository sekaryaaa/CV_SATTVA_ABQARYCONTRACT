@extends('layouts.admin')

@section('title', 'Edit Penghargaan - CV SATTVA')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-2xl font-bold text-[#3C2922]">Edit Penghargaan</h2>
    <a href="{{ route('admin.tentang.penghargaan.index') }}"
        class="px-4 py-2 bg-gray-600 text-white rounded-md text-sm hover:bg-gray-700 transition">
        ← Kembali
    </a>
</div>

{{-- Penangkap Pesan Error --}}
@if ($errors->any())
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md mb-6" role="alert">
    <p class="font-bold mb-1">Terjadi kesalahan input data:</p>
    <ul class="list-disc pl-5 text-sm">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.tentang.penghargaan.update', $penghargaan->id) }}"
    method="POST"
    enctype="multipart/form-data"
    class="bg-white p-8 rounded-lg border border-gray-100 shadow-sm space-y-6 max-w-2xl">
    @csrf
    @method('PUT')

    <h3 class="text-lg font-black text-[#3C2922] border-b pb-2 flex items-center gap-2">
        <i class="fa-solid fa-trophy text-[#C8A165]"></i> Detail Penghargaan
    </h3>

    {{-- Nama Penghargaan --}}
    <div>
        <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Nama Penghargaan</label>
        <input type="text" name="nama" value="{{ old('nama', $penghargaan->nama) }}"
            class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20" required>
    </div>

    {{-- Tahun --}}
    <div>
        <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Tahun</label>
        <input type="number" name="tahun" min="1900" max="{{ date('Y') }}" value="{{ old('tahun', $penghargaan->tahun) }}"
            class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20" required>
    </div>

    {{-- Deskripsi --}}
    <div>
        <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Deskripsi</label>
        <textarea name="deskripsi" rows="4"
            class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20"
            required>{{ old('deskripsi', $penghargaan->deskripsi) }}</textarea>
    </div>

    {{-- File input --}}
    <div>
        <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Foto Penghargaan (Bisa unggah banyak sekaligus, kosongkan jika tidak diganti)</label>
        
        {{-- Tampilkan Pratinjau Foto Eksis --}}
        @if($penghargaan->foto && is_array($penghargaan->foto))
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-4">
            @foreach($penghargaan->foto as $img)
            <div class="border border-gray-200 p-1 bg-gray-50 rounded-md shadow-sm relative">
                <img src="{{ asset('storage/' . $img) }}" class="w-full h-24 object-cover rounded-md">
            </div>
            @endforeach
        </div>
        @endif

        <input type="file" name="foto[]" multiple class="w-full border border-gray-200 rounded-md px-4 py-2 text-sm bg-white">
        <p class="text-xs text-gray-400 mt-1">*Jika mengunggah foto baru, semua foto lama akan digantikan.</p>
    </div>

    {{-- Button Submit --}}
    <div class="flex justify-end pt-4">
        <button type="submit"
            class="px-8 py-3 bg-[#3C2922] text-white font-bold rounded-md shadow-md hover:bg-[#C8A165] hover:text-[#3C2922] transition duration-200">
            <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan Perubahan
        </button>
    </div>
</form>
@endsection