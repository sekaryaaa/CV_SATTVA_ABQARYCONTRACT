@extends('layouts.admin')

@section('title', 'Daftar Anggota Tim - CV SATTVA')

@section('content')

{{-- =========================================================
     HEADER
========================================================= --}}
<div class="flex items-center justify-between mb-8">

    <div>

        <h2 class="text-3xl font-extrabold text-[#3C2922] tracking-wide">
            Daftar Anggota Tim
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Kelola personil profesional, desainer, arsitek, dan staf CV SATTVA.
        </p>

    </div>


    <a
        href="{{ route('admin.tentang.karyawan.create') }}"
        class="px-5 py-3
               bg-[#3C2922]
               text-white
               font-bold
               rounded-lg
               shadow-sm
               hover:bg-[#C8A165]
               hover:text-[#3C2922]
               transition
               duration-200
               flex items-center gap-2">

        <i class="fa-solid fa-plus text-sm"></i>

        Tambah Anggota Tim

    </a>

</div>


{{-- =========================================================
     TABEL ANGGOTA TIM
========================================================= --}}
<div
    class="bg-white
           rounded-xl
           border border-gray-100
           shadow-sm
           p-6
           overflow-hidden">

    @if($karyawan->isEmpty())

    {{-- DATA KOSONG --}}
    <div class="text-center py-16 text-gray-400">

        <div class="text-5xl mb-4">
            <i class="fa-regular fa-folder-open"></i>
        </div>

        <p class="font-medium text-base">
            Belum ada anggota tim terdaftar
        </p>

    </div>

    @else

    <div class="overflow-x-auto">

        <table
            id="karyawan-table"
            class="w-full divide-y divide-gray-100">

            <thead>

                <tr
                    class="text-left
                               text-xs
                               font-bold
                               uppercase
                               tracking-wider
                               text-gray-400
                               bg-gray-50">

                    <th class="px-4 py-4 rounded-l-lg whitespace-nowrap">
                        No
                    </th>

                    <th class="px-4 py-4 whitespace-nowrap">
                        Foto
                    </th>

                    <th class="px-4 py-4 whitespace-nowrap">
                        Nama Lengkap
                    </th>

                    <th class="px-4 py-4 whitespace-nowrap">
                        Jabatan
                    </th>

                    <th class="px-4 py-4 whitespace-nowrap">
                        Divisi Tim
                    </th>

                    <th class="px-4 py-4 whitespace-nowrap">
                        Kontak & Alamat
                    </th>

                    <th
                        class="px-4 py-4
                                   text-center
                                   rounded-r-lg
                                   whitespace-nowrap">

                        Aksi

                    </th>

                </tr>

            </thead>


            <tbody
                class="divide-y
                           divide-gray-50
                           text-sm
                           font-medium
                           text-gray-700">

                @foreach($karyawan as $index => $item)

                <tr class="hover:bg-gray-50/80 transition">

                    {{-- NO --}}
                    <td
                        class="px-4 py-5
                                       text-gray-400
                                       whitespace-nowrap">

                        {{ $index + 1 }}

                    </td>


                    {{-- FOTO --}}
                    <td class="px-4 py-5">

                        @if($item->foto)

                        <img
                            src="{{ asset('storage/' . $item->foto) }}"
                            class="w-14 h-14
                                               object-cover
                                               rounded-lg
                                               border border-gray-100
                                               shadow-sm"
                            alt="{{ $item->nama }}">

                        @else

                        <div
                            class="w-14 h-14
                                               bg-gray-100
                                               rounded-lg
                                               flex items-center
                                               justify-center
                                               text-xs
                                               text-gray-400">

                            No Foto

                        </div>

                        @endif

                    </td>


                    {{-- NAMA --}}
                    <td
                        class="px-4 py-5
                                       font-bold
                                       text-[#3C2922]">

                        {{ $item->nama }}

                    </td>


                    {{-- JABATAN --}}
                    <td class="px-4 py-5 text-gray-500">

                        {{ $item->jabatan }}

                    </td>


                    {{-- DIVISI --}}
                    <td class="px-4 py-5">

                        <span
                            class="px-3 py-1.5
                                           text-xs
                                           font-bold
                                           rounded-md
                                           bg-[#3C2922]/5
                                           text-[#3C2922]
                                           inline-block
                                           whitespace-nowrap">

                            {{ $item->tim }}

                        </span>

                    </td>


                    {{-- KONTAK --}}
                    <td
                        class="px-4 py-5
                                       text-xs
                                       text-gray-500">

                        <div
                            class="flex items-center
                                           gap-2
                                           whitespace-nowrap">

                            <i
                                class="fa-regular
                                               fa-envelope
                                               text-[11px]">
                            </i>

                            {{ $item->email }}

                        </div>

                        <div
                            class="flex items-center
                                           gap-2
                                           mt-1
                                           whitespace-nowrap">

                            <i
                                class="fa-solid
                                               fa-phone
                                               text-[11px]">
                            </i>

                            {{ $item->notelepon }}

                        </div>

                    </td>


                    {{-- AKSI --}}
                    <td
                        class="px-4 py-5
                                       text-center
                                       whitespace-nowrap">

                        <div
                            class="flex items-center
                                           justify-center
                                           gap-2">

                            {{-- DETAIL --}}
                            <button
                                type="button"
                                onclick="openDetailModal({{ json_encode($item) }})"
                                class="px-3 py-2
                                               bg-emerald-50
                                               text-emerald-600
                                               hover:bg-emerald-600
                                               hover:text-white
                                               rounded-lg
                                               text-xs
                                               font-bold
                                               transition
                                               flex items-center
                                               gap-1.5">

                                <i
                                    class="fa-solid
                                                   fa-eye
                                                   text-[10px]">
                                </i>

                                Detail

                            </button>


                            {{-- EDIT --}}
                            <a
                                href="{{ route('admin.tentang.karyawan.edit', $item->id) }}"
                                class="px-3 py-2
                                               bg-blue-50
                                               text-blue-600
                                               hover:bg-blue-600
                                               hover:text-white
                                               rounded-lg
                                               text-xs
                                               font-bold
                                               transition
                                               flex items-center
                                               gap-1.5">

                                <i
                                    class="fa-solid
                                                   fa-pen-to-square
                                                   text-[10px]">
                                </i>

                                Edit

                            </a>


                            {{-- HAPUS --}}
                            <form
                                action="{{ route('admin.tentang.karyawan.destroy', $item->id) }}"
                                method="POST"
                                class="inline-block"
                                onsubmit="return confirm('Yakin ingin menghapus data anggota tim ini?')">

                                @csrf

                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="px-3 py-2
                                                   bg-rose-50
                                                   text-rose-600
                                                   hover:bg-rose-600
                                                   hover:text-white
                                                   rounded-lg
                                                   text-xs
                                                   font-bold
                                                   transition
                                                   flex items-center
                                                   gap-1.5">

                                    <i
                                        class="fa-solid
                                                       fa-trash-can
                                                       text-[10px]">
                                    </i>

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    @endif

</div>



{{-- =========================================================
     MODAL DETAIL ANGGOTA
========================================================= --}}
<div
    id="detailModal"
    class="fixed inset-0
           z-50
           hidden
           overflow-y-auto
           bg-black/50
           backdrop-blur-sm
           flex items-center
           justify-center
           p-4">

    <div
        id="modalContent"
        class="bg-white
               w-full
               max-w-2xl
               rounded-xl
               shadow-2xl
               border
               overflow-hidden
               transform
               transition-all
               duration-300
               scale-95
               opacity-0">


        {{-- HEADER MODAL --}}
        <div
            class="px-6 py-5
                   bg-[#3C2922]
                   text-white
                   flex justify-between
                   items-center">

            <h3
                class="font-bold text-lg"
                id="modalTitle">

                Detail Anggota Tim

            </h3>

            <button
                type="button"
                onclick="closeDetailModal()"
                class="text-white/70
                       hover:text-white
                       text-2xl
                       font-bold">

                &times;

            </button>

        </div>


        {{-- ISI MODAL --}}
        <div
            class="p-6
                   space-y-5
                   max-h-[75vh]
                   overflow-y-auto
                   text-sm
                   text-gray-700">


            {{-- DATA UTAMA --}}
            <div
                class="flex flex-col
                       sm:flex-row
                       gap-5
                       items-center
                       bg-gray-50
                       p-5
                       rounded-lg
                       border border-gray-100">


                {{-- FOTO --}}
                <div class="w-32 h-32 flex-shrink-0">

                    <img
                        id="detailFoto"
                        src=""
                        alt="Foto Anggota"
                        class="w-full
                               h-full
                               object-cover
                               rounded-lg
                               border border-gray-200
                               shadow-sm">

                </div>


                {{-- INFORMASI --}}
                <div
                    class="space-y-2
                           flex-1
                           w-full">

                    <div
                        class="text-xl
                               font-black
                               text-[#3C2922]"
                        id="detailNama">
                    </div>


                    <div
                        class="text-xs
                               font-bold
                               text-amber-600
                               uppercase
                               tracking-widest"
                        id="detailJabatan">
                    </div>


                    <div
                        class="flex
                               justify-between
                               border-t
                               pt-2">

                        <span class="text-gray-400">
                            Divisi Tim:
                        </span>

                        <span
                            class="font-semibold"
                            id="detailTim">
                        </span>

                    </div>


                    <div
                        class="flex
                               justify-between">

                        <span class="text-gray-400">
                            Email:
                        </span>

                        <span
                            class="font-semibold"
                            id="detailEmail">
                        </span>

                    </div>


                    <div
                        class="flex
                               justify-between">

                        <span class="text-gray-400">
                            No. Telepon:
                        </span>

                        <span
                            class="font-semibold"
                            id="detailPhone">
                        </span>

                    </div>


                    <div
                        class="flex
                               justify-between
                               gap-4">

                        <span class="text-gray-400">
                            Alamat:
                        </span>

                        <span
                            class="font-semibold
                                   text-right"
                            id="detailAlamat">
                        </span>

                    </div>

                </div>

            </div>


            {{-- DESKRIPSI --}}
            <div>

                <strong
                    class="text-[#3C2922]
                           text-xs
                           font-bold
                           uppercase
                           tracking-wider
                           block">

                    Deskripsi Profil

                </strong>

                <div
                    id="detailDeskripsi"
                    class="text-gray-600
                           mt-2
                           whitespace-pre-line
                           bg-gray-50
                           p-3
                           rounded-md
                           border border-gray-100
                           text-xs">
                </div>

            </div>


            {{-- PENGALAMAN --}}
            <div>

                <strong
                    class="text-[#3C2922]
                           text-xs
                           font-bold
                           uppercase
                           tracking-wider
                           block">

                    Pengalaman Kerja & Portofolio

                </strong>

                <div
                    id="detailPengalaman"
                    class="text-gray-600
                           mt-2
                           whitespace-pre-line
                           bg-gray-50
                           p-3
                           rounded-md
                           border border-gray-100
                           text-xs">
                </div>

            </div>


            {{-- SOCIAL MEDIA --}}
            <div
                class="grid
                       grid-cols-1
                       sm:grid-cols-2
                       gap-4
                       text-xs">


                {{-- INSTAGRAM --}}
                <div
                    class="flex items-center
                           gap-2
                           bg-gray-50
                           p-3
                           rounded-md
                           border">

                    <i
                        class="fa-brands
                               fa-instagram
                               text-rose-600
                               text-base">
                    </i>

                    <div>

                        <span
                            class="text-[10px]
                                   text-gray-400
                                   font-bold
                                   block
                                   uppercase">

                            Instagram

                        </span>

                        <span
                            class="font-bold
                                   text-gray-700"
                            id="detailInstagram">
                        </span>

                    </div>

                </div>


                {{-- LINKEDIN --}}
                <div
                    class="flex items-center
                           gap-2
                           bg-gray-50
                           p-3
                           rounded-md
                           border">

                    <i
                        class="fa-brands
                               fa-linkedin
                               text-blue-700
                               text-base">
                    </i>

                    <div>

                        <span
                            class="text-[10px]
                                   text-gray-400
                                   font-bold
                                   block
                                   uppercase">

                            LinkedIn

                        </span>

                        <a
                            href=""
                            id="detailLinkedIn"
                            target="_blank"
                            class="font-bold
                                   text-blue-600
                                   hover:underline
                                   text-xs
                                   truncate
                                   block
                                   max-w-xs">

                        </a>

                    </div>

                </div>

            </div>

        </div>


        {{-- FOOTER MODAL --}}
        <div
            class="px-6 py-4
                   bg-gray-50
                   flex justify-end">

            <button
                type="button"
                onclick="closeDetailModal()"
                class="px-5 py-2.5
                       bg-gray-600
                       text-white
                       rounded-lg
                       text-sm
                       hover:bg-gray-700
                       transition">

                Tutup

            </button>

        </div>

    </div>

</div>



{{-- =========================================================
     GALERI KARYAWAN
========================================================= --}}
<div
    class="mt-8
           bg-white
           rounded-xl
           border border-gray-100
           shadow-sm
           p-6">


    {{-- HEADER GALERI --}}
    <div
        class="flex
               items-center
               justify-between
               mb-6">

        <div>

            <h3
                class="text-2xl
                       font-extrabold
                       text-[#3C2922]">

                Galeri Karyawan

            </h3>

            <p
                class="text-sm
                       text-gray-500
                       mt-1">

                Kelola foto utama dan dokumentasi kegiatan tim CV SATTVA.

            </p>

        </div>


        <a
            href="{{ route('admin.tentang.karyawan.galeri.create') }}"
            class="px-5 py-3
                   bg-[#3C2922]
                   text-white
                   font-bold
                   rounded-lg
                   shadow-sm
                   hover:bg-[#C8A165]
                   hover:text-[#3C2922]
                   transition
                   duration-200
                   flex items-center
                   gap-2">

            <i class="fa-solid fa-plus text-sm"></i>

            Tambah Foto

        </a>

    </div>


    {{-- =====================================================
         DATA GALERI
    ====================================================== --}}
    @php

    $fotoUtama = $galeri
    ->where('kategori', 'Foto Utama')
    ->first();

    $fotoKegiatan = $galeri
    ->where('kategori', 'Foto Kegiatan');

    @endphp


    {{-- =====================================================
         JIKA GALERI KOSONG
    ====================================================== --}}
    @if($galeri->isEmpty())

    <div
        class="text-center
                   py-12
                   border-2
                   border-dashed
                   border-gray-200
                   rounded-lg">

        <i
            class="fa-regular
                       fa-images
                       text-4xl
                       text-gray-300
                       mb-3">
        </i>

        <h4
            class="font-bold
                       text-gray-600">

            Belum Ada Foto Galeri

        </h4>

        <p
            class="text-sm
                       text-gray-400
                       mt-1">

            Silakan tambahkan foto utama atau foto kegiatan.

        </p>

    </div>


    @else


    {{-- =================================================
             FOTO UTAMA
        ================================================== --}}
    <div class="mb-8">

        <div
            class="flex
                       items-center
                       gap-2
                       mb-4">

            <i
                class="fa-solid
                           fa-star
                           text-[#C8A165]">
            </i>

            <h4
                class="font-bold
                           text-[#3C2922]">

                Foto Utama

            </h4>

        </div>


        @if($fotoUtama)

        <div
            class="grid
                           grid-cols-1
                           lg:grid-cols-2
                           gap-6
                           border
                           border-gray-200
                           rounded-lg
                           overflow-hidden">


            {{-- FOTO --}}
            <div
                class="bg-gray-100">

                <img
                    src="{{ asset('storage/' . $fotoUtama->foto) }}"
                    alt="{{ $fotoUtama->judul }}"
                    class="w-full
                                   h-80
                                   object-cover">

            </div>


            {{-- INFORMASI --}}
            <div
                class="p-6
                               flex
                               flex-col
                               justify-center">

                <span
                    class="inline-flex
                                   w-fit
                                   items-center
                                   gap-2
                                   px-3
                                   py-1
                                   bg-[#F7F3EE]
                                   text-[#6B4423]
                                   text-xs
                                   font-bold
                                   rounded-full
                                   mb-4">

                    <i class="fa-solid fa-star"></i>

                    Foto Utama

                </span>


                <h5
                    class="text-xl
                                   font-bold
                                   text-[#3C2922]">

                    {{ $fotoUtama->judul }}

                </h5>


                <p
                    class="text-sm
                                   text-gray-500
                                   mt-3
                                   leading-relaxed">

                    {{ $fotoUtama->deskripsi ?? 'Tidak ada deskripsi.' }}

                </p>


                {{-- AKSI FOTO UTAMA --}}
                <div
                    class="grid
                                   grid-cols-2
                                   gap-2
                                   mt-6">

                    {{-- EDIT --}}
                    <a
                        href="{{ route('admin.tentang.karyawan.galeri.edit', $fotoUtama->id) }}"
                        class="w-full
                                       px-4
                                       py-2.5
                                       bg-[#F7F3EE]
                                       text-[#6B4423]
                                       rounded-lg
                                       font-semibold
                                       hover:bg-[#C8A165]
                                       hover:text-white
                                       transition
                                       flex items-center
                                       justify-center
                                       gap-2">

                        <i class="fa-solid fa-pen-to-square"></i>

                        Edit

                    </a>


                    {{-- HAPUS --}}
                    <form
                        action="{{ route('admin.tentang.karyawan.galeri.destroy', $fotoUtama->id) }}"
                        method="POST"
                        class="w-full"
                        onsubmit="return confirm('Yakin ingin menghapus foto utama ini?')">

                        @csrf

                        @method('DELETE')

                        <button
                            type="submit"
                            class="w-full
                                           px-4
                                           py-2.5
                                           bg-red-50
                                           text-red-600
                                           rounded-lg
                                           font-semibold
                                           hover:bg-red-100
                                           transition
                                           flex items-center
                                           justify-center
                                           gap-2">

                            <i class="fa-solid fa-trash"></i>

                            Hapus

                        </button>

                    </form>

                </div>

            </div>

        </div>


        @else

        <div
            class="border-2
                           border-dashed
                           border-gray-200
                           rounded-lg
                           py-10
                           text-center">

            <i
                class="fa-regular
                               fa-image
                               text-3xl
                               text-gray-300">
            </i>

            <p
                class="text-sm
                               text-gray-500
                               mt-3">

                Belum ada foto utama.

            </p>

        </div>

        @endif

    </div>



    {{-- =================================================
             FOTO KEGIATAN
        ================================================== --}}
    <div>

        {{-- HEADER --}}
        <div
            class="flex
                       items-center
                       gap-2
                       mb-5">

            <i
                class="fa-solid
                           fa-images
                           text-[#C8A165]">
            </i>

            <h4
                class="font-bold
                           text-[#3C2922]">

                Foto Kegiatan

            </h4>

        </div>


        @if($fotoKegiatan->isEmpty())

        {{-- KOSONG --}}
        <div
            class="border-2
                           border-dashed
                           border-gray-200
                           rounded-lg
                           py-10
                           text-center">

            <i
                class="fa-regular
                               fa-images
                               text-3xl
                               text-gray-300">
            </i>

            <p
                class="text-sm
                               text-gray-500
                               mt-3">

                Belum ada foto kegiatan.

            </p>

        </div>


        @else

        {{-- =================================================
                     GRID FOTO KEGIATAN
                ================================================== --}}
        <div
            class="grid
                           grid-cols-1
                           sm:grid-cols-2
                           lg:grid-cols-3
                           xl:grid-cols-4
                           gap-5">

            @foreach($fotoKegiatan as $item)

            {{-- CARD FOTO --}}
            <div
                class="border
                                   border-gray-200
                                   rounded-xl
                                   overflow-hidden
                                   bg-white
                                   shadow-sm
                                   hover:shadow-md
                                   transition">


                {{-- FOTO --}}
                <div
                    class="relative
                                       w-full
                                       h-48
                                       bg-gray-100
                                       overflow-hidden">

                    @if($item->foto)

                    <img
                        src="{{ asset('storage/' . $item->foto) }}"
                        alt="{{ $item->judul }}"
                        class="w-full
                                               h-full
                                               object-cover">

                    @else

                    <div
                        class="w-full
                                               h-full
                                               flex
                                               items-center
                                               justify-center
                                               text-gray-400">

                        <div class="text-center">

                            <i
                                class="fa-regular
                                                       fa-image
                                                       text-3xl
                                                       mb-2">
                            </i>

                            <p class="text-xs">
                                Tidak ada foto
                            </p>

                        </div>

                    </div>

                    @endif

                </div>


                {{-- INFORMASI --}}
                <div class="p-4">

                    {{-- JUDUL --}}
                    <h5
                        class="font-bold
                                           text-[#3C2922]
                                           text-base
                                           truncate">

                        {{ $item->judul }}

                    </h5>


                    {{-- DESKRIPSI --}}
                    <p
                        class="text-xs
                                           text-gray-500
                                           mt-2
                                           line-clamp-3
                                           min-h-[48px]">

                        {{ $item->deskripsi ?? 'Tidak ada deskripsi.' }}

                    </p>


                    {{-- =================================================
                                     TOMBOL EDIT + HAPUS
                                ================================================== --}}
                    <div
                        class="grid
                                           grid-cols-2
                                           gap-2
                                           mt-4">


                        {{-- EDIT --}}
                        <a
                            href="{{ route('admin.tentang.karyawan.galeri.edit', $item->id) }}"
                            class="w-full
                                               px-3
                                               py-2.5
                                               bg-[#F7F3EE]
                                               text-[#6B4423]
                                               rounded-lg
                                               text-sm
                                               font-semibold
                                               hover:bg-[#C8A165]
                                               hover:text-white
                                               transition
                                               flex items-center
                                               justify-center
                                               gap-2">

                            <i
                                class="fa-solid
                                                   fa-pen-to-square">
                            </i>

                            <span>
                                Edit
                            </span>

                        </a>


                        {{-- HAPUS --}}
                        <form
                            action="{{ route('admin.tentang.karyawan.galeri.destroy', $item->id) }}"
                            method="POST"
                            class="w-full"
                            onsubmit="return confirm('Yakin ingin menghapus foto ini?')">

                            @csrf

                            @method('DELETE')

                            <button
                                type="submit"
                                class="w-full
                                                   px-3
                                                   py-2.5
                                                   bg-red-50
                                                   text-red-600
                                                   rounded-lg
                                                   text-sm
                                                   font-semibold
                                                   hover:bg-red-100
                                                   transition
                                                   flex items-center
                                                   justify-center
                                                   gap-2">

                                <i
                                    class="fa-solid
                                                       fa-trash">
                                </i>

                                <span>
                                    Hapus
                                </span>

                            </button>

                        </form>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

        @endif

    </div>


    {{-- =====================================================
         INI @ENDIF UNTUK:
         @if($galeri->isEmpty())
    ====================================================== --}}
    @endif

</div>



{{-- =========================================================
     JAVASCRIPT
========================================================= --}}
@push('scripts')

<script>
    /* =========================================================
       DATATABLE
    ========================================================= */

    $(function() {

        if ($('#karyawan-table').length) {

            $('#karyawan-table').DataTable({

                pageLength: 10,

                language: {

                    search: "Cari:",

                    lengthMenu: "Tampilkan _MENU_ data",

                    info: "Showing _START_ to _END_ of _TOTAL_ entries",

                    paginate: {
                        previous: "Previous",
                        next: "Next"
                    }

                }

            });

        }

    });



    /* =========================================================
       DETAIL MODAL
    ========================================================= */

    function openDetailModal(item) {

        document.getElementById('detailNama').innerText =
            item.nama || '-';


        document.getElementById('detailJabatan').innerText =
            item.jabatan || '-';


        document.getElementById('detailTim').innerText =
            item.tim || '-';


        document.getElementById('detailEmail').innerText =
            item.email || '-';


        document.getElementById('detailPhone').innerText =
            item.notelepon || '-';


        document.getElementById('detailAlamat').innerText =
            item.alamat || '-';


        document.getElementById('detailDeskripsi').innerText =
            item.deskripsi || '-';


        document.getElementById('detailPengalaman').innerText =
            item.pengalaman || '-';



        /* =====================================================
           INSTAGRAM
        ====================================================== */

        document.getElementById('detailInstagram').innerText =
            item.instagram && item.instagram !== '-' ?
            '@' + item.instagram :
            '-';



        /* =====================================================
           LINKEDIN
        ====================================================== */

        const linkedinLink =
            document.getElementById('detailLinkedIn');


        if (item.linkedin && item.linkedin !== '-') {

            linkedinLink.href =
                item.linkedin;

            linkedinLink.innerText =
                'Buka Profil LinkedIn';

        } else {

            linkedinLink.innerText =
                '-';

            linkedinLink.removeAttribute('href');

        }



        /* =====================================================
           FOTO
        ====================================================== */

        const imgBox =
            document.getElementById('detailFoto');


        const storageUrl =
            "{{ asset('storage') }}/";


        if (item.foto) {

            imgBox.src =
                storageUrl + item.foto;

            imgBox.style.display =
                'block';

        } else {

            imgBox.src =
                '';

            imgBox.style.display =
                'none';

        }



        /* =====================================================
           BUKA MODAL
        ====================================================== */

        document.body.classList.add(
            'overflow-hidden'
        );


        const modal =
            document.getElementById('detailModal');


        modal.classList.remove(
            'hidden'
        );


        const modalContent =
            document.getElementById('modalContent');


        setTimeout(function() {

            modalContent.classList.remove(
                'scale-95',
                'opacity-0'
            );


            modalContent.classList.add(
                'scale-100',
                'opacity-100'
            );

        }, 50);

    }



    /* =========================================================
       TUTUP MODAL
    ========================================================= */

    function closeDetailModal() {

        const modal =
            document.getElementById('detailModal');


        const modalContent =
            document.getElementById('modalContent');


        modalContent.classList.remove(
            'scale-100',
            'opacity-100'
        );


        modalContent.classList.add(
            'scale-95',
            'opacity-0'
        );


        document.body.classList.remove(
            'overflow-hidden'
        );


        setTimeout(function() {

            modal.classList.add(
                'hidden'
            );

        }, 200);

    }



    /* =========================================================
       KLIK AREA GELAP UNTUK TUTUP MODAL
    ========================================================= */

    document.getElementById('detailModal')
        .addEventListener('click', function(event) {

            if (event.target === this) {

                closeDetailModal();

            }

        });



    /* =========================================================
       ESC UNTUK TUTUP MODAL
    ========================================================= */

    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {

            const modal =
                document.getElementById('detailModal');


            if (
                modal &&
                !modal.classList.contains('hidden')
            ) {

                closeDetailModal();

            }

        }

    });
</script>

@endpush

@endsection