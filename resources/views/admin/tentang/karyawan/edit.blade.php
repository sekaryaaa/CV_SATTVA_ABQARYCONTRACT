@extends('layouts.admin')

@section('title', 'Edit Anggota Tim - CV SATTVA')

@section('content')

<div class="flex justify-between items-center mb-8">
    <h2 class="text-2xl font-bold text-[#3C2922]">
        Edit Anggota Tim
    </h2>

    ```
    <a href="{{ route('admin.tentang.karyawan.index') }}"
        class="px-4 py-2 bg-gray-600 text-white rounded-md text-sm hover:bg-gray-700 transition">
        ← Kembali
    </a>
    ```

</div>

{{-- Pesan Error --}}
@if ($errors->any()) <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md mb-6" role="alert">

    ```
    <p class="font-bold mb-1">
        Terjadi kesalahan input data:
    </p>

    <ul class="list-disc pl-5 text-sm">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>

</div>
```

@endif

{{-- Pesan Sukses --}}
@if (session('success')) <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md mb-6">
    {{ session('success') }}
</div>
@endif

<form action="{{ route('admin.tentang.karyawan.update', $karyawan->id) }}"
    method="POST"
    enctype="multipart/form-data"
    class="bg-white p-8 rounded-lg border border-gray-100 shadow-sm space-y-6 max-w-4xl">

    ```
    @csrf
    @method('PUT')


    {{-- ========================================= --}}
    {{-- INFORMASI ANGGOTA TIM --}}
    {{-- ========================================= --}}

    <h3 class="text-lg font-black text-[#3C2922] border-b pb-2 flex items-center gap-2">
        <i class="fa-solid fa-user-tie text-[#C8A165]"></i>
        Informasi Anggota Tim
    </h3>


    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


        {{-- Nama --}}
        <div>

            <label class="block text-xs font-bold uppercase text-gray-400 mb-1">
                Nama Anggota
            </label>

            <input
                type="text"
                name="nama"
                value="{{ old('nama', $karyawan->nama) }}"
                class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20 focus:outline-none"
                required>

        </div>


        {{-- Jabatan --}}
        <div>

            <label class="block text-xs font-bold uppercase text-gray-400 mb-1">
                Jabatan Spesifik
            </label>

            <input
                type="text"
                name="jabatan"
                value="{{ old('jabatan', $karyawan->jabatan) }}"
                class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20 focus:outline-none"
                required>

        </div>


        {{-- Tim / Divisi --}}
        <div>

            <label class="block text-xs font-bold uppercase text-gray-400 mb-1">
                Divisi Tim
            </label>

            <select
                name="tim"
                class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20 focus:outline-none"
                required>

                <option value="">
                    -- Pilih Divisi --
                </option>

                @php
                $daftarTim = [
                'CEO',
                'Manajemen',
                'Perancangan dan Desain',
                'Pelaksanaan Proyek',
                'Pemasaran dan Pelayanan',
                'Administrasi dan Keuangan'
                ];
                @endphp

                @foreach ($daftarTim as $timName)

                <option
                    value="{{ $timName }}"
                    {{ old('tim', $karyawan->tim) === $timName ? 'selected' : '' }}>
                    {{ $timName }}
                </option>

                @endforeach

            </select>

        </div>


        {{-- Email --}}
        <div>

            <label class="block text-xs font-bold uppercase text-gray-400 mb-1">
                Alamat Email
            </label>

            <input
                type="email"
                name="email"
                value="{{ old('email', $karyawan->email) }}"
                class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20 focus:outline-none"
                required>

        </div>


        {{-- Nomor Telepon --}}
        <div>

            <label class="block text-xs font-bold uppercase text-gray-400 mb-1">
                Nomor Telepon/WA
            </label>

            <input
                type="text"
                name="notelepon"
                value="{{ old('notelepon', $karyawan->notelepon) }}"
                class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20 focus:outline-none"
                required>

        </div>


        {{-- Alamat --}}
        <div>

            <label class="block text-xs font-bold uppercase text-gray-400 mb-1">
                Alamat Rumah
            </label>

            <input
                type="text"
                name="alamat"
                value="{{ old('alamat', $karyawan->alamat) }}"
                class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20 focus:outline-none"
                required>

        </div>

    </div>


    {{-- ========================================= --}}
    {{-- DESKRIPSI PROFIL --}}
    {{-- ========================================= --}}

    <div>

        <label class="block text-xs font-bold uppercase text-gray-400 mb-1">
            Deskripsi Narasi Profil
        </label>

        <textarea
            name="deskripsi"
            rows="4"
            class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20 focus:outline-none"
            required>{{ old('deskripsi', $karyawan->deskripsi) }}</textarea>

    </div>


    {{-- ========================================= --}}
    {{-- PENGALAMAN --}}
    {{-- ========================================= --}}

    <div>

        <label class="block text-xs font-bold uppercase text-gray-400 mb-1">
            Pengalaman Kerja / Portofolio Utama
        </label>

        <textarea
            name="pengalaman"
            rows="3"
            placeholder="Contoh: 5 Tahun di Bidang Arsitektur Lanskap..."
            class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20 focus:outline-none">{{ old('pengalaman', $karyawan->pengalaman) }}</textarea>

    </div>


    {{-- ========================================= --}}
    {{-- MEDIA SOSIAL --}}
    {{-- ========================================= --}}

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">


        {{-- Instagram --}}
        <div>

            <label class="block text-xs font-bold uppercase text-gray-400 mb-1">
                Username Instagram (Tanpa @)
            </label>

            <input
                type="text"
                name="instagram"
                value="{{ old('instagram', $karyawan->instagram) }}"
                placeholder="Contoh: cv.sattva"
                class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20 focus:outline-none">

        </div>


        {{-- LinkedIn --}}
        <div>

            <label class="block text-xs font-bold uppercase text-gray-400 mb-1">
                Link URL LinkedIn
            </label>

            <input
                type="url"
                name="linkedin"
                value="{{ old('linkedin', $karyawan->linkedin) }}"
                placeholder="Contoh: https://linkedin.com/in/username"
                class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20 focus:outline-none">

        </div>

    </div>


    {{-- ========================================= --}}
    {{-- FOTO PROFIL --}}
    {{-- ========================================= --}}

    <div class="pt-4 border-t border-gray-100">

        <label class="block text-xs font-bold uppercase text-gray-400 mb-2">
            Foto Anggota (Kosongkan jika tidak diganti)
        </label>


        @if ($karyawan->foto)

        <img
            src="{{ asset('storage/' . $karyawan->foto) }}"
            alt="Foto {{ $karyawan->nama }}"
            class="w-32 h-32 object-cover rounded-md mb-3 border border-gray-200 shadow-sm">

        <p class="text-xs text-gray-400 mb-2">
            File saat ini:

            <span class="font-semibold underline text-[#3C2922]">
                {{ $karyawan->foto }}
            </span>
        </p>

        @endif


        <input
            type="file"
            name="foto"
            accept="image/jpeg,image/png,image/jpg,image/webp,image/svg+xml"
            class="w-full border border-gray-200 rounded-md px-4 py-2 text-sm bg-white">

        <p class="text-xs text-gray-400 mt-1">
            Format: JPG, JPEG, PNG, WEBP, atau SVG. Maksimal 2 MB.
        </p>

    </div>


    {{-- ========================================= --}}
    {{-- BUTTON --}}
    {{-- ========================================= --}}

    <div class="flex justify-end pt-4">

        <button
            type="submit"
            class="px-8 py-3 bg-[#3C2922] text-white font-bold rounded-md shadow-md hover:bg-[#C8A165] hover:text-[#3C2922] transition duration-200">

            <i class="fa-solid fa-floppy-disk mr-1"></i>

            Simpan Perubahan

        </button>

    </div>
    ```

</form>

@endsection