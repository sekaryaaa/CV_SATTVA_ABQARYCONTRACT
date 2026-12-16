@extends('layouts.admin')

@section('title', 'Tambah Kontak')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-[#3C2922]">Tambah Kontak Baru</h2>
    <a href="{{ route('kontak.index') }}"
        class="px-4 py-2 bg-gray-600 text-white rounded-lg text-sm hover:bg-gray-700 transition shadow">
        ← Kembali
    </a>
</div>

<form action="{{ route('kontak.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="bg-white p-6 rounded-xl shadow-md border border-gray-100 space-y-4 max-w-2xl">
    @csrf

    <div>
        <label class="block font-medium text-gray-700 mb-1">Nama / Cabang Kantor</label>
        <input type="text"
            name="kantor"
            value="{{ old('kantor') }}"
            placeholder="Contoh: Kantor Jakarta"
            class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-amber-200 outline-none" required>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block font-medium text-gray-700 mb-1">Email</label>
            <input type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="company@gmail.com"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-amber-200 outline-none" required>
        </div>

        <div>
            <label class="block font-medium text-gray-700 mb-1">No Telepon (Tampilan)</label>
            <input type="text"
                name="notelepon"
                value="{{ old('notelepon') }}"
                placeholder="Contoh: 08123456789"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-amber-200 outline-none" required>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block font-medium text-gray-700 mb-1">Nomor WhatsApp Link</label>
            <input type="text"
                name="linkwa"
                value="{{ old('linkwa') }}"
                placeholder="Contoh: 628123456789"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-amber-200 outline-none">
            <p class="text-xs text-gray-400 mt-1">*Awali dengan kode negara tanpa tanda + (Contoh: 628xxx)</p>
        </div>

        <div>
            <label class="block font-medium text-gray-700 mb-1">Link / Iframe Google Maps</label>
            <input type="text"
                name="linkgmaps"
                value="{{ old('linkgmaps') }}"
                placeholder="Paste link share atau tag <iframe> peta di sini"
                class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-amber-200 outline-none">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
        <div>
            <label class="block font-medium text-gray-700 mb-1">Foto Utama Kantor</label>
            <input type="file"
                name="foto"
                class="w-full border rounded-lg px-3 py-2 text-sm text-gray-50">
        </div>

        <div>
            <label class="block font-medium text-gray-700 mb-1">Foto QR Code WhatsApp</label>
            <input type="file"
                name="fotoqr"
                class="w-full border rounded-lg px-3 py-2 text-sm text-gray-50">
        </div>
    </div>

    <div class="pt-4 border-t border-gray-100 flex justify-end">
        <button type="submit"
            class="px-5 py-2.5 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition shadow">
            Simpan Kontak
        </button>
    </div>
</form>

@endsection