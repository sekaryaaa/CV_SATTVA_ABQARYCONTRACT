@extends('layouts.admin')

@section('title', 'Tambah Perusahaan - CV SATTVA')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-2xl font-bold text-[#3C2922]">Tambah Perusahaan Baru</h2>
    <a href="{{ route('admin.tentang.perusahaan.index') }}" 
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

<form action="{{ route('admin.tentang.perusahaan.store') }}" 
    method="POST" 
    enctype="multipart/form-data"
    class="bg-white p-8 rounded-lg border border-gray-100 shadow-sm space-y-6 max-w-4xl">
    @csrf

    <h3 class="text-lg font-black text-[#3C2922] border-b pb-2 flex items-center gap-2">
        <i class="fa-solid fa-circle-info text-[#C8A165]"></i> Informasi Profil Perusahaan
    </h3>

    {{-- Visi Misi --}}
    <div>
        <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Visi Misi</label>
        <textarea name="visimisi" rows="3" 
            class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20" 
            required>{{ old('visimisi') }}</textarea>
    </div>

    {{-- Sejarah --}}
    <div>
        <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Sejarah</label>
        <textarea name="sejarah" rows="3" 
            class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20" 
            required>{{ old('sejarah') }}</textarea>
    </div>

    {{-- Makna Logo --}}
    <div>
        <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Makna Logo</label>
        <textarea name="maknalogo" rows="2" 
            class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20" 
            required>{{ old('maknalogo') }}</textarea>
    </div>

    {{-- Tiga Layanan Terpisah (Format JSON) --}}
    <div class="space-y-4 pt-4 border-t border-gray-100">
        <h4 class="text-sm font-bold text-[#3C2922] flex items-center gap-1.5 mb-3">
            <i class="fa-solid fa-gears text-[#C8A165]"></i> Tiga Layanan Utama (Excel Services)
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @for ($i = 0; $i < 3; $i++)
            <div class="bg-gray-50/50 p-5 rounded-md border border-gray-200/80 space-y-3.5">
                <span class="text-xs font-black text-[#C8A165] tracking-wider block border-b pb-1">LAYANAN {{ $i + 1 }}</span>
                
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Judul Layanan</label>
                    <input type="text" name="layanan[{{ $i }}][judul]" 
                        value="{{ old("layanan.{$i}.judul") }}" 
                        placeholder="Contoh: Desain Interior"
                        class="w-full border border-gray-200 bg-white rounded-md px-3 py-1.5 text-xs focus:ring-1 focus:ring-[#3C2922]/20" required>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Kode Icon FontAwesome</label>
                    <input type="text" name="layanan[{{ $i }}][icon]" 
                        value="{{ old("layanan.{$i}.icon") }}" 
                        placeholder="Contoh: fa-solid fa-couch"
                        class="w-full border border-gray-200 bg-white rounded-md px-3 py-1.5 text-xs focus:ring-1 focus:ring-[#3C2922]/20" required>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Deskripsi Pendek</label>
                    <textarea name="layanan[{{ $i }}][deskripsi]" rows="3" 
                        placeholder="Deskripsi singkat mengenai layanan arsitektur ini..."
                        class="w-full border border-gray-200 bg-white rounded-md px-3 py-1.5 text-xs focus:ring-1 focus:ring-[#3C2922]/20" required>{{ old("layanan.{$i}.deskripsi") }}</textarea>
                </div>
            </div>
            @endfor
        </div>
    </div>

    {{-- Upload File --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100">
        <div>
            <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Foto Sejarah</label>
            <input type="file" name="foto_sejarah" class="w-full border border-gray-200 rounded-md px-4 py-2 text-sm bg-white">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-gray-400 mb-2">Foto Logo</label>
            <input type="file" name="foto_logo" class="w-full border border-gray-200 rounded-md px-4 py-2 text-sm bg-white">
        </div>
    </div>

    {{-- Tombol Aksi --}}
    <div class="flex justify-end pt-4 border-t border-gray-100">
        <button type="submit" 
            class="px-8 py-3 bg-[#3C2922] text-white font-bold rounded-md shadow-md hover:bg-[#C8A165] hover:text-[#3C2922] transition duration-200">
            <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan Perusahaan
        </button>
    </div>
</form>
@endsection