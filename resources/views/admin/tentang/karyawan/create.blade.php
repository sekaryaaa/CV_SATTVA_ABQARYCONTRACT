@extends('layouts.admin')

@section('title', 'Tambah Karyawan')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-semibold">Tambah Karyawan Baru</h2>
    <a href="{{ route('admin.tentang.karyawan.index') }}" class="px-3 py-2 bg-gray-600 text-white rounded text-sm">
        ← Kembali
    </a>
</div>

<form action="{{ route('admin.tentang.karyawan.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="bg-white p-8 rounded-xl shadow-md space-y-6 full-w">
    @csrf

    {{-- Nama Karyawan --}}
    <div>
        <label class="block font-medium mb-1">Nama Karyawan</label>
        <input type="text"
            name="nama"
            value="{{ old('nama') }}"
            class="w-full border rounded px-3 py-2" required>
    </div>

    {{-- Jabatan --}}
    <div>
        <label class="block font-medium mb-1">Jabatan</label>
        <input type="text"
            name="jabatan"
            value="{{ old('jabatan') }}"
            class="w-full border rounded px-3 py-2" required>
    </div>

    {{-- Tim --}}
    <div>
        <label class="block font-medium mb-1">Tim</label>
        <select name="tim" class="w-full border rounded px-3 py-2" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="CEO">CEO</option>
            <option value="Manajemen">Manajemen</option>
            <option value="Perancangan dan Desain ">Perancangan dan Desain</option>
            <option value="Pelaksanaan Proyek">Pelaksanaan Proyek</option>
            <option value="Pemasaran dan Pelayanan">Pemasaran dan Pelayanan</option>
            <option value="Administrasi dan Keuangan">Administrasi dan Keuangan</option>
        </select>
    </div>

    {{-- Email --}}
    <div>
        <label class="block font-medium mb-1">Email</label>
        <input type="text"
            name="email"
            value="{{ old('email') }}"
            class="w-full border rounded px-3 py-2" required>
    </div>

    {{--NoTelepon --}}
    <div>
        <label class="block font-medium mb-1">No Telepon</label>
        <input type="text"
            name="notelepon"
            value="{{ old('notelepon') }}"
            class="w-full border rounded px-3 py-2" required>
    </div>

    {{--Alamat --}}
    <div>
        <label class="block font-medium mb-1">Alamat</label>
        <input type="text"
            name="alamat"
            value="{{ old('alamat') }}"
            class="w-full border rounded px-3 py-2" required>
    </div>

    {{-- Deskripsi --}}
    <div>
        <label class="block font-medium mb-1">Deskripsi</label>
        <textarea name="deskripsi"
            rows="3"
            value="{{ old('deskripsi') }}"
            class="w-full border rounded px-3 py-2"></textarea>
    </div>

    {{-- Pengalaman --}}
    <div>
        <label class="block font-medium mb-1">Pengalaman Kerja / Proyek</label>
        <textarea name="pengalaman"
            rows="3" class="w-full border rounded px-3 py-2"
            placeholder="Contoh: 5 Tahun di Bidang Arsitektur Lanskap">{{ old('pengalaman', $tim->pengalaman ?? '') }}</textarea>
    </div>

    {{-- Media Sosial --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block font-medium mb-1">Username Instagram</label>
            <input type="text"
                name="instagram"
                value="{{ old('instagram', $tim->instagram ?? '') }}"
                class="w-full border rounded px-3 py-2" placeholder="Contoh: cv.sattva">
        </div>
        <div>
            <label class="block font-medium mb-1">Link LinkedIn</label>
            <input type="url"
                name="linkedin"
                value="{{ old('linkedin', $tim->linkedin ?? '') }}"
                class="w-full border rounded px-3 py-2" placeholder="Contoh: https://linkedin.com/in/username">
        </div>
    </div>

    {{-- Gambar --}}
    <div>
        <label class="block font-medium mb-1">Gambar Tim</label>
        <input type="file"
            name="foto"
            class="w-full border rounded px-3 py-2">
    </div>

    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
        Simpan
    </button>
</form>
@endsection