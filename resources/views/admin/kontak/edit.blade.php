@extends('layouts.admin')

@section('title', 'Edit Kontak - CV SATTVA')

@section('content')

<div class="flex flex-col md:flex-row justify-between md:items-center gap-4 mb-8">

    <h2 class="text-2xl font-bold text-[#3C2922]">
        Edit Kontak: {{ $kontak->kantor }}
    </h2>

    <a href="{{ route('kontak.index') }}"
        class="px-4 py-2 bg-gray-600 text-white rounded-md text-sm hover:bg-gray-700 transition self-start md:self-auto">

        ← Kembali

    </a>

</div>


{{-- Penangkap Pesan Error --}}
@if ($errors->any())

<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md mb-6"
    role="alert">

    <p class="font-bold mb-1">
        Terjadi kesalahan input data:
    </p>

    <ul class="list-disc pl-5 text-sm">

        @foreach ($errors->all() as $error)

        <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif


<form action="{{ route('kontak.update', $kontak->id) }}"
    method="POST"
    enctype="multipart/form-data"
    class="bg-white p-8 rounded-lg border border-gray-100 shadow-sm space-y-6 w-full max-w-2xl">

    @csrf
    @method('PUT')


    <h3 class="text-lg font-black text-[#3C2922] border-b pb-2 flex items-center gap-2">

        <i class="fa-solid fa-address-book text-[#C8A165]"></i>

        Detail Kontak Kantor

    </h3>


    {{-- Nama Kantor --}}
    <div>

        <label class="block text-xs font-bold uppercase text-gray-400 mb-1">
            Nama / Cabang Kantor
        </label>

        <input type="text"
            name="kantor"
            value="{{ old('kantor', $kontak->kantor) }}"
            class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20"
            required>

    </div>


    {{-- Email & No Telepon --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div class="min-w-0">

            <label class="block text-xs font-bold uppercase text-gray-400 mb-1">
                Email
            </label>

            <input type="email"
                name="email"
                value="{{ old('email', $kontak->email) }}"
                class="w-full min-w-0 border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20"
                required>

        </div>


        <div class="min-w-0">

            <label class="block text-xs font-bold uppercase text-gray-400 mb-1">
                No Telepon (Tampilan)
            </label>

            <input type="text"
                name="notelepon"
                value="{{ old('notelepon', $kontak->notelepon) }}"
                class="w-full min-w-0 border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20"
                required>

        </div>

    </div>


    {{-- WhatsApp & Maps --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div class="min-w-0">

            <label class="block text-xs font-bold uppercase text-gray-400 mb-1">
                Nomor WhatsApp Link
            </label>

            <input type="text"
                name="linkwa"
                value="{{ old('linkwa', $kontak->linkwa) }}"
                placeholder="Contoh: 628123456789"
                class="w-full min-w-0 border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20">

            <p class="text-[10px] text-gray-400 mt-1">
                *Awali dengan kode negara (Contoh: 628xxx)
            </p>

        </div>


        <div class="min-w-0">

            <label class="block text-xs font-bold uppercase text-gray-400 mb-1">
                Link / Iframe Google Maps
            </label>

            <input type="text"
                name="linkgmaps"
                value="{{ old('linkgmaps', $kontak->linkmaps) }}"
                class="w-full min-w-0 border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20">

        </div>

    </div>


    {{-- Files --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-100">


        {{-- FOTO UTAMA --}}
        <div class="min-w-0 overflow-hidden">

            <label class="block text-xs font-bold uppercase text-gray-400 mb-2">

                Foto Utama Kantor
                (Kosongkan jika tidak diganti)

            </label>


            @if($kontak->foto)

            <img src="{{ asset('storage/' . $kontak->foto) }}"
                class="w-full h-32 object-cover rounded-md mb-3 border border-gray-200 shadow-sm">


            <p class="text-xs text-gray-400 mb-2 min-w-0">

                File saat ini:

                <span class="font-semibold underline text-[#3C2922] break-all">
                    {{ $kontak->foto }}
                </span>

            </p>

            @endif


            <input type="file"
                name="foto"
                class="w-full min-w-0 max-w-full border border-gray-200 rounded-md px-4 py-2 text-sm bg-white">

        </div>


        {{-- FOTO QR --}}
        <div class="min-w-0 overflow-hidden">

            <label class="block text-xs font-bold uppercase text-gray-400 mb-2">

                Foto QR Code WhatsApp
                (Kosongkan jika tidak diganti)

            </label>


            @if($kontak->fotoqr)

            <img src="{{ asset('storage/' . $kontak->fotoqr) }}"
                class="w-32 h-32 max-w-full object-cover rounded-md mb-3 border border-gray-200 shadow-sm">


            <p class="text-xs text-gray-400 mb-2 min-w-0">

                File saat ini:

                <span class="font-semibold underline text-[#3C2922] break-all">
                    {{ $kontak->fotoqr }}
                </span>

            </p>

            @endif


            <input type="file"
                name="fotoqr"
                class="w-full min-w-0 max-w-full border border-gray-200 rounded-md px-4 py-2 text-sm bg-white">

        </div>

    </div>


    {{-- Button Submit --}}
    <div class="flex justify-end pt-4">

        <button type="submit"
            class="px-8 py-3 bg-[#3C2922] text-white font-bold rounded-md shadow-md hover:bg-[#C8A165] hover:text-[#3C2922] transition duration-200">

            <i class="fa-solid fa-floppy-disk mr-1"></i>

            Perbarui Kontak

        </button>

    </div>

</form>

@endsection