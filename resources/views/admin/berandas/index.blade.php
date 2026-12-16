@extends('layouts.admin')

@section('title', 'Manajemen Beranda')

@section('content')

<div class="space-y-6">

    {{-- HEADER HALAMAN --}}
    <div class="mb-2">
        <h1 class="text-2xl font-bold text-[#3C2922]">
            Manajemen Beranda
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Kelola seluruh konten yang ditampilkan pada halaman beranda perusahaan.
        </p>
    </div>

    {{-- =========================================================
        1. HERO BANNER
    ========================================================== --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 overflow-hidden">

        {{-- HEADER --}}
        <div class="flex items-center justify-between mb-6">

            <div>
                <h3 class="text-xl font-bold text-[#3C2922]">
                    Hero Banner
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Kelola banner utama pada halaman beranda.
                </p>
            </div>


            {{-- TOMBOL TAMBAH JIKA BELUM ADA --}}
            @if($berandas->isEmpty())

            <a
                href="{{ route('admin.berandas.create') }}"
                class="inline-flex items-center justify-center gap-1.5 min-w-[90px] px-4 py-2.5 bg-[#3C2922] text-white hover:bg-[#C8A165] hover:text-[#3C2922] rounded-md text-xs font-semibold transition">

                <i class="fa-solid fa-plus"></i>
                Tambah

            </a>

            @endif

        </div>


        {{-- JIKA BELUM ADA DATA --}}
        @if($berandas->isEmpty())

        <div class="text-center py-12 text-gray-400">

            <div class="text-5xl mb-3">
                <i class="fa-regular fa-image"></i>
            </div>

            <p class="font-medium">
                Belum ada Hero Banner
            </p>

            <p class="text-xs mt-1">
                Silakan tambahkan Hero Banner.
            </p>

        </div>


        {{-- JIKA SUDAH ADA DATA --}}
        @else

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-gray-100">

                <thead>
                    <tr class="text-left text-xs font-bold uppercase tracking-wider text-gray-400 bg-gray-50">

                        <th class="px-4 py-3 rounded-l-md">
                            Gambar
                        </th>

                        <th class="px-4 py-3">
                            Slogan Utama
                        </th>

                        <th class="px-4 py-3">
                            Sub Slogan
                        </th>

                        <th class="px-4 py-3 text-center rounded-r-md">
                            Aksi
                        </th>

                    </tr>
                </thead>


                <tbody class="divide-y divide-gray-50 text-sm text-gray-700">

                    @foreach($berandas as $b)

                    <tr class="hover:bg-gray-50/80 transition">

                        {{-- GAMBAR --}}
                        <td class="px-4 py-4 align-top">

                            @if($b->gambar_hero)

                            <img
                                src="{{ asset('storage/' . $b->gambar_hero) }}"
                                class="w-40 h-24 object-cover rounded-md border border-gray-200 shadow-sm"
                                alt="Hero Banner">

                            @else

                            <span class="text-gray-400 italic text-xs">
                                Tidak ada gambar
                            </span>

                            @endif

                        </td>


                        {{-- SLOGAN --}}
                        <td class="px-4 py-4 align-top">

                            <div class="font-bold text-[#3C2922]">
                                {{ $b->slogan_utama }}
                            </div>

                        </td>


                        {{-- SUB SLOGAN --}}
                        <td class="px-4 py-4 align-top">

                            <div class="text-gray-500 max-w-md">
                                {{ $b->sub_slogan }}
                            </div>

                        </td>


                        {{-- AKSI --}}
                        <td class="px-4 py-4 text-center align-top">

                            <div class="flex items-center justify-center gap-2">

                                {{-- DETAIL --}}
                                <button
                                    type="button"
                                    onclick='openHeroDetailModal(@json($b))'
                                    class="inline-flex items-center justify-center gap-1.5 min-w-[76px] px-3 py-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-md text-xs font-semibold transition">

                                    <i class="fa-solid fa-eye text-[10px]"></i>
                                    Detail

                                </button>


                                {{-- EDIT --}}
                                <a
                                    href="{{ route('admin.berandas.edit', $b->id) }}"
                                    class="inline-flex items-center justify-center gap-1.5 min-w-[64px] px-3 py-2 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-md text-xs font-semibold transition">

                                    <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                    Edit

                                </a>


                                {{-- HAPUS --}}
                                <form
                                    action="{{ route('admin.berandas.destroy', $b->id) }}"
                                    method="POST"
                                    class="inline-block"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus Hero Banner ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="inline-flex items-center justify-center gap-1.5 min-w-[70px] px-3 py-2 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-md text-xs font-semibold transition">

                                        <i class="fa-solid fa-trash-can text-[10px]"></i>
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
        2. INFORMASI PERUSAHAAN
    ========================================================== --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 overflow-hidden">

        {{-- HEADER --}}
        <div class="flex items-center justify-between mb-6">

            <div>
                <h3 class="text-xl font-bold text-[#3C2922]">
                    Informasi Perusahaan
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Kelola informasi singkat mengenai perusahaan.
                </p>
            </div>


            {{-- TOMBOL TAMBAH --}}
            {{-- SELALU MUNCUL KARENA INFORMASI PERUSAHAAN BUKAN DATA SINGLE --}}
            <a
                href="{{ route('admin.berandas.informasi.create') }}"
                class="inline-flex items-center justify-center gap-1.5 min-w-[90px] px-4 py-2.5 bg-[#3C2922] text-white hover:bg-[#C8A165] hover:text-[#3C2922] rounded-md text-xs font-semibold transition">

                <i class="fa-solid fa-plus"></i>
                Tambah

            </a>

        </div>


        {{-- JIKA BELUM ADA DATA --}}
        @if($informasiperusahaan->isEmpty())

        <div class="text-center py-12 text-gray-400">

            <div class="text-5xl mb-3">
                <i class="fa-solid fa-circle-info"></i>
            </div>

            <p class="font-medium">
                Belum ada informasi perusahaan
            </p>

            <p class="text-xs mt-1">
                Silakan tambahkan informasi perusahaan.
            </p>

        </div>


        {{-- JIKA SUDAH ADA DATA --}}
        @else

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-gray-100">

                {{-- HEADER TABLE --}}
                <thead>

                    <tr class="text-left text-xs font-bold uppercase tracking-wider text-gray-400 bg-gray-50">

                        {{-- JUDUL --}}
                        <th class="px-4 py-3 rounded-l-md">
                            Judul
                        </th>

                        {{-- DESKRIPSI --}}
                        <th class="px-4 py-3">
                            Deskripsi
                        </th>

                        {{-- AKSI --}}
                        <th class="px-4 py-3 text-center rounded-r-md">
                            Aksi
                        </th>

                    </tr>

                </thead>


                {{-- BODY TABLE --}}
                <tbody class="divide-y divide-gray-50 text-sm text-gray-700">

                    @foreach($informasiperusahaan as $informasi)

                    <tr class="hover:bg-gray-50/80 transition">

                        {{-- =================================================
                            JUDUL
                        ================================================== --}}
                        <td class="px-4 py-4 align-top">

                            <div class="font-bold text-[#3C2922]">
                                {{ $informasi->judul }}
                            </div>

                        </td>


                        {{-- =================================================
                            DESKRIPSI
                        ================================================== --}}
                        <td class="px-4 py-4 align-top">

                            <div class="text-gray-500 max-w-2xl leading-relaxed">
                                {{ $informasi->deskripsi }}
                            </div>

                        </td>


                        {{-- =================================================
                            AKSI
                        ================================================== --}}
                        <td class="px-4 py-4 text-center align-top">

                            <div class="flex items-center justify-center gap-2">

                                {{-- DETAIL --}}
                                <button
                                    type="button"
                                    onclick='openInformasiDetailModal(@json($informasi))'
                                    class="inline-flex items-center justify-center gap-1.5 w-[78px] h-[36px] bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-md text-xs font-semibold transition">

                                    <i class="fa-solid fa-eye text-[10px]"></i>
                                    Detail

                                </button>


                                {{-- EDIT --}}
                                <a
                                    href="{{ route('admin.berandas.informasi.edit', $informasi->id) }}"
                                    class="inline-flex items-center justify-center gap-1.5 w-[78px] h-[36px] bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-md text-xs font-semibold transition">

                                    <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                    Edit

                                </a>


                                {{-- HAPUS --}}
                                <form
                                    action="{{ route('admin.berandas.informasi.destroy', $informasi->id) }}"
                                    method="POST"
                                    class="inline-block">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus informasi perusahaan ini?')"
                                        class="inline-flex items-center justify-center gap-1.5 w-[78px] h-[36px] bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-md text-xs font-semibold transition">

                                        <i class="fa-solid fa-trash-can text-[10px]"></i>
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
        3. SLOGAN PERUSAHAAN
    ========================================================== --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 overflow-hidden">

        {{-- HEADER --}}
        <div class="flex items-center justify-between mb-6">

            <div>
                <h3 class="text-xl font-bold text-[#3C2922]">
                    Slogan Perusahaan
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Kelola slogan, sub slogan, dan gambar slogan perusahaan.
                </p>
            </div>


            {{-- TOMBOL TAMBAH JIKA BELUM ADA --}}
            @if($sloganperusahaan->isEmpty())

            <a
                href="{{ route('admin.berandas.slogan.create') }}"
                class="inline-flex items-center justify-center gap-1.5 min-w-[90px] px-4 py-2.5 bg-[#3C2922] text-white hover:bg-[#C8A165] hover:text-[#3C2922] rounded-md text-xs font-semibold transition">

                <i class="fa-solid fa-plus"></i>
                Tambah

            </a>

            @endif

        </div>


        {{-- JIKA BELUM ADA DATA --}}
        @if($sloganperusahaan->isEmpty())

        <div class="text-center py-12 text-gray-400">

            <div class="text-5xl mb-3">
                <i class="fa-solid fa-quote-left"></i>
            </div>

            <p class="font-medium">
                Belum ada slogan perusahaan
            </p>

            <p class="text-xs mt-1">
                Silakan tambahkan slogan perusahaan.
            </p>

        </div>


        {{-- JIKA SUDAH ADA --}}
        @else

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-gray-100">

                <thead>

                    <tr class="text-left text-xs font-bold uppercase tracking-wider text-gray-400 bg-gray-50">

                        <th class="px-4 py-3 rounded-l-md">
                            Gambar
                        </th>

                        <th class="px-4 py-3">
                            Slogan
                        </th>

                        <th class="px-4 py-3">
                            Sub Slogan
                        </th>

                        <th class="px-4 py-3 text-center rounded-r-md">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-50 text-sm text-gray-700">

                    @foreach($sloganperusahaan as $slogan)

                    <tr class="hover:bg-gray-50/80 transition">

                        {{-- GAMBAR --}}
                        <td class="px-4 py-4 align-top">

                            @if($slogan->gambar)

                            <img
                                src="{{ asset('storage/' . $slogan->gambar) }}"
                                class="w-40 h-24 object-cover rounded-md border border-gray-200 shadow-sm"
                                alt="Gambar Slogan">

                            @else

                            <span class="text-gray-400 italic text-xs">
                                Tidak ada gambar
                            </span>

                            @endif

                        </td>


                        {{-- SLOGAN --}}
                        <td class="px-4 py-4 align-top">

                            <div class="font-bold text-[#3C2922]">
                                {{ $slogan->slogan }}
                            </div>

                        </td>


                        {{-- SUB SLOGAN --}}
                        <td class="px-4 py-4 align-top">

                            <div class="text-gray-500 max-w-md">
                                {{ $slogan->sub_slogan }}
                            </div>

                        </td>


                        {{-- AKSI --}}
                        <td class="px-4 py-4 text-center align-top">

                            <div class="flex items-center justify-center gap-2">

                                {{-- DETAIL --}}
                                <button
                                    type="button"
                                    onclick='openSloganDetailModal(@json($slogan))'
                                    class="inline-flex items-center justify-center gap-1.5 min-w-[76px] px-3 py-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-md text-xs font-semibold transition">

                                    <i class="fa-solid fa-eye text-[10px]"></i>
                                    Detail

                                </button>


                                {{-- EDIT --}}
                                <a
                                    href="{{ route('admin.berandas.slogan.edit', $slogan->id) }}"
                                    class="inline-flex items-center justify-center gap-1.5 min-w-[64px] px-3 py-2 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-md text-xs font-semibold transition">

                                    <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                    Edit

                                </a>


                                {{-- HAPUS --}}
                                <form
                                    action="{{ route('admin.berandas.slogan.destroy', $slogan->id) }}"
                                    method="POST"
                                    class="inline-block"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus slogan perusahaan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="inline-flex items-center justify-center gap-1.5 min-w-[70px] px-3 py-2 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-md text-xs font-semibold transition">

                                        <i class="fa-solid fa-trash-can text-[10px]"></i>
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

    {{-- 4. STATISTIK PERUSAHAAN  --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 overflow-hidden"> {{-- HEADER --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-xl font-bold text-[#3C2922]"> Statistik Perusahaan </h3>
                <p class="text-sm text-gray-500 mt-1"> Kelola statistik perusahaan. </p>
            </div>
            {{-- TOMBOL TAMBAH --}}
            <a href="{{ route('admin.berandas.statistik.create') }}"
                class="inline-flex items-center justify-center gap-1.5 min-w-[90px] px-4 py-2.5 bg-[#3C2922] text-white hover:bg-[#C8A165] hover:text-[#3C2922] rounded-md text-xs font-semibold transition"> <i class="fa-solid fa-plus"></i> Tambah </a>
        </div>

        {{-- JIKA BELUM ADA DATA --}}
        @if($statistik->isEmpty())

        <div class="text-center py-12 text-gray-400">
            <div class="text-5xl mb-3">
                <i class="fa-solid fa-circle-info"></i>
            </div>
            <p class="font-medium"> Belum ada statistik perusahaan </p>
            <p class="text-xs mt-1"> Silakan tambahkan statistik perusahaan. </p>
        </div>

        {{-- JIKA SUDAH ADA DATA --}}
        @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">

                {{-- HEADER TABLE --}}
                <thead>
                    <tr class="text-left text-xs font-bold uppercase tracking-wider text-gray-400 bg-gray-50"> {{-- NAMA --}}
                        <th class="px-4 py-3 rounded-l-md"> Nama </th>
                        {{-- Nilai --}}
                        <th class="px-4 py-3"> Nilai </th>
                        {{-- AKSI --}}
                        <th class="px-4 py-3 text-center rounded-r-md"> Aksi </th>
                    </tr>
                </thead>

                {{-- BODY TABLE --}}
                <tbody class="divide-y divide-gray-50 text-sm text-gray-700">
                    @foreach($statistik as $statistik)
                    <tr class="hover:bg-gray-50/80 transition">

                        {{-- NAMA --}}
                        <td class="px-4 py-4 align-top">
                            <div class="font-bold text-[#3C2922]"> {{ $statistik->nama }} </div>
                        </td>
                        {{-- NILAI --}}
                        <td class="px-4 py-4 align-top">
                            <div class="text-gray-500 max-w-2xl leading-relaxed"> {{ $statistik->nilai }} </div>
                        </td>
                        {{-- AKSI --}}
                        <td class="px-4 py-4 text-center align-top">
                            <div class="flex items-center justify-center gap-2">

                                <button
                                    type="button"
                                    onclick='openStatistikDetailModal(@json($statistik))'
                                    class="inline-flex items-center justify-center gap-1.5 w-[78px] h-[36px] bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-md text-xs font-semibold transition">

                                    <i class="fa-solid fa-eye text-[10px]"></i>
                                    Detail

                                </button>
                                {{-- EDIT --}}
                                <a href="{{ route('admin.berandas.statistik.edit', $statistik->id) }}"
                                    class="inline-flex items-center justify-center gap-1.5 w-[78px] h-[36px] bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-md text-xs font-semibold transition"> <i class="fa-solid fa-pen-to-square text-[10px]"></i> Edit </a> {{-- HAPUS --}}
                                <form action="{{ route('admin.berandas.statistik.destroy', $statistik->id) }}"
                                    method="POST" class="inline-block">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus statistik perusahaan ini?')" class="inline-flex items-center justify-center gap-1.5 w-[78px] h-[36px] bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-md text-xs font-semibold transition"> <i class="fa-solid fa-trash-can text-[10px]"></i> Hapus </button>
                                </form>
                            </div>
                        </td>
                    </tr> @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    {{-- =========================================================
        5. LAYANAN
    ========================================================== --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 overflow-hidden">

        {{-- HEADER --}}
        <div class="flex items-center justify-between mb-6">

            <div>
                <h3 class="text-xl font-bold text-[#3C2922]">
                    Layanan
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Kelola layanan yang ditawarkan perusahaan.
                </p>
            </div>


            {{-- TAMBAH --}}
            <a
                href="{{ route('admin.berandas.layanan.create') }}"
                class="inline-flex items-center justify-center gap-1.5 min-w-[90px] px-4 py-2.5 bg-[#3C2922] text-white hover:bg-[#C8A165] hover:text-[#3C2922] rounded-md text-xs font-semibold transition">

                <i class="fa-solid fa-plus"></i>
                Tambah

            </a>

        </div>


        {{-- JIKA BELUM ADA --}}
        @if($layanan->isEmpty())

        <div class="text-center py-12 text-gray-400">

            <div class="text-5xl mb-3">
                <i class="fa-solid fa-briefcase"></i>
            </div>

            <p class="font-medium">
                Belum ada layanan
            </p>

            <p class="text-xs mt-1">
                Silakan tambahkan layanan.
            </p>

        </div>


        {{-- JIKA SUDAH ADA --}}
        @else

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-gray-100">

                <thead>

                    <tr class="text-left text-xs font-bold uppercase tracking-wider text-gray-400 bg-gray-50">

                        <th class="px-4 py-3 rounded-l-md">
                            Gambar
                        </th>

                        <th class="px-4 py-3">
                            Judul
                        </th>

                        <th class="px-4 py-3">
                            Deskripsi
                        </th>

                        <th class="px-4 py-3 text-center rounded-r-md">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-50 text-sm text-gray-700">

                    @foreach($layanan as $itemLayanan)

                    <tr class="hover:bg-gray-50/80 transition">

                        {{-- GAMBAR --}}
                        <td class="px-4 py-4 align-top">

                            @if($itemLayanan->gambar)

                            <img
                                src="{{ asset('storage/' . $itemLayanan->gambar) }}"
                                class="w-40 h-24 object-cover rounded-md border border-gray-200 shadow-sm"
                                alt="Gambar Layanan">

                            @else

                            <span class="text-gray-400 italic text-xs">
                                Tidak ada gambar
                            </span>

                            @endif

                        </td>


                        {{-- JUDUL --}}
                        <td class="px-4 py-4 align-top">

                            <div class="font-bold text-[#3C2922]">
                                {{ $itemLayanan->judul }}
                            </div>

                        </td>


                        {{-- DESKRIPSI --}}
                        <td class="px-4 py-4 align-top">

                            <div class="text-gray-500 text-sm leading-relaxed max-w-xl">
                                {{ $itemLayanan->deskripsi }}
                            </div>

                        </td>


                        {{-- AKSI --}}
                        <td class="px-4 py-4 text-center align-top">

                            <div class="flex items-center justify-center gap-2">

                                {{-- DETAIL --}}
                                <button
                                    type="button"
                                    onclick='openLayananDetailModal(@json($itemLayanan))'
                                    class="inline-flex items-center justify-center gap-1.5 min-w-[76px] px-3 py-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-md text-xs font-semibold transition">

                                    <i class="fa-solid fa-eye text-[10px]"></i>
                                    Detail

                                </button>


                                {{-- EDIT --}}
                                <a
                                    href="{{ route('admin.berandas.layanan.edit', $itemLayanan->id) }}"
                                    class="inline-flex items-center justify-center gap-1.5 min-w-[64px] px-3 py-2 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-md text-xs font-semibold transition">

                                    <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                    Edit

                                </a>


                                {{-- HAPUS --}}
                                <form
                                    action="{{ route('admin.berandas.layanan.destroy', $itemLayanan->id) }}"
                                    method="POST"
                                    class="inline-block"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="inline-flex items-center justify-center gap-1.5 min-w-[70px] px-3 py-2 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-md text-xs font-semibold transition">

                                        <i class="fa-solid fa-trash-can text-[10px]"></i>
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

</div>

{{-- =========================================================
    6. TESTIMONI
========================================================== --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 overflow-hidden mt-6">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-6">

        <div>
            <h3 class="text-xl font-bold text-[#3C2922]">
                Testimoni
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Kelola gambar testimoni dari klien.
            </p>
        </div>

        {{-- TAMBAH --}}
        <a
            href="{{ route('admin.berandas.testimoni.create') }}"
            class="inline-flex items-center justify-center gap-1.5 min-w-[90px] px-4 py-2.5 bg-[#3C2922] text-white hover:bg-[#C8A165] hover:text-[#3C2922] rounded-md text-xs font-semibold transition">

            <i class="fa-solid fa-plus"></i>
            Tambah

        </a>

    </div>

    {{-- lanjutkan isi Testimoni kamu di sini --}}

    {{-- JIKA BELUM ADA --}}
    @if($testimoni->isEmpty())

    <div class="text-center py-12 text-gray-400">

        <div class="text-5xl mb-3">
            <i class="fa-solid fa-comment-dots"></i>
        </div>

        <p class="font-medium">
            Belum ada testimoni
        </p>

        <p class="text-xs mt-1">
            Silakan tambahkan gambar testimoni.
        </p>

    </div>


    {{-- JIKA SUDAH ADA --}}
    @else

    <div class="overflow-x-auto">

        <table class="w-full divide-y divide-gray-100">

            {{-- ================= HEADER TABEL ================= --}}
            <thead>

                <tr class="text-left text-xs font-bold uppercase tracking-wider text-gray-400 bg-gray-50">

                    <th class="px-6 py-3 rounded-l-md w-[70%]">
                        Gambar Testimoni
                    </th>

                    <th class="px-6 py-3 text-center rounded-r-md w-[30%]">
                        Aksi
                    </th>

                </tr>

            </thead>


            {{-- ================= BODY ================= --}}
            <tbody class="divide-y divide-gray-50 text-sm text-gray-700">

                @foreach($testimoni as $itemTestimoni)

                <tr class="hover:bg-gray-50/80 transition">

                    {{-- GAMBAR --}}
                    <td class="px-6 py-5 align-middle">

                        @if($itemTestimoni->gambar)

                        <div class="flex items-center">

                            <img
                                src="{{ asset('storage/' . $itemTestimoni->gambar) }}"
                                class="w-64 h-36 object-cover rounded-lg border border-gray-200 shadow-sm"
                                alt="Gambar Testimoni">

                        </div>

                        @else

                        <div class="flex items-center gap-2 text-gray-400 italic text-xs">

                            <i class="fa-regular fa-image"></i>

                            Tidak ada gambar

                        </div>

                        @endif

                    </td>


                    {{-- AKSI --}}
                    <td class="px-6 py-5 align-middle">

                        <div class="flex items-center justify-center gap-2">

                            {{-- DETAIL --}}
                            <button
                                type="button"
                                onclick='openTestimoniDetailModal(@json($itemTestimoni))'
                                class="inline-flex items-center justify-center gap-1.5 min-w-[76px] px-3 py-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-md text-xs font-semibold transition">

                                <i class="fa-solid fa-eye text-[10px]"></i>
                                Detail

                            </button>


                            {{-- EDIT --}}
                            <a
                                href="{{ route('admin.berandas.testimoni.edit', $itemTestimoni->id) }}"
                                class="inline-flex items-center justify-center gap-1.5 min-w-[64px] px-3 py-2 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-md text-xs font-semibold transition">

                                <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                Edit

                            </a>


                            {{-- HAPUS --}}
                            <form
                                action="{{ route('admin.berandas.testimoni.destroy', $itemTestimoni->id) }}"
                                method="POST"
                                class="inline-block"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus testimoni ini?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center gap-1.5 min-w-[70px] px-3 py-2 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-md text-xs font-semibold transition">

                                    <i class="fa-solid fa-trash-can text-[10px]"></i>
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
    7. KLIEN
========================================================== --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 overflow-hidden mt-6">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-6">

        <div>
            <h3 class="text-xl font-bold text-[#3C2922]">
                Klien
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Kelola data klien perusahaan.
            </p>
        </div>


        {{-- TAMBAH --}}
        <a
            href="{{ route('admin.berandas.klien.create') }}"
            class="inline-flex items-center justify-center gap-1.5 min-w-[90px] px-4 py-2.5 bg-[#3C2922] text-white hover:bg-[#C8A165] hover:text-[#3C2922] rounded-md text-xs font-semibold transition">

            <i class="fa-solid fa-plus"></i>
            Tambah

        </a>

    </div>


    {{-- JIKA BELUM ADA --}}
    @if($klien->isEmpty())

    <div class="text-center py-12 text-gray-400">

        <div class="text-5xl mb-3">
            <i class="fa-solid fa-building"></i>
        </div>

        <p class="font-medium">
            Belum ada klien
        </p>

        <p class="text-xs mt-1">
            Silakan tambahkan data klien.
        </p>

    </div>


    {{-- JIKA SUDAH ADA --}}
    @else

    <div class="overflow-x-auto">

        <table class="w-full divide-y divide-gray-100">

            {{-- HEADER TABEL --}}
            <thead>

                <tr class="text-left text-xs font-bold uppercase tracking-wider text-gray-400 bg-gray-50">

                    <th class="px-6 py-3 rounded-l-md w-[35%]">
                        Logo
                    </th>

                    <th class="px-6 py-3 w-[35%]">
                        Nama Klien
                    </th>

                    <th class="px-6 py-3 text-center rounded-r-md w-[30%]">
                        Aksi
                    </th>

                </tr>

            </thead>


            {{-- BODY --}}
            <tbody class="divide-y divide-gray-50 text-sm text-gray-700">

                @foreach($klien as $itemKlien)

                <tr class="hover:bg-gray-50/80 transition">

                    {{-- LOGO --}}
                    <td class="px-6 py-5 align-middle">

                        @if($itemKlien->logo)

                        <img
                            src="{{ asset('storage/' . $itemKlien->logo) }}"
                            class="w-32 h-20 object-contain rounded-lg border border-gray-200 bg-white p-2 shadow-sm"
                            alt="Logo {{ $itemKlien->nama }}">

                        @else

                        <span class="text-gray-400 italic text-xs">
                            Tidak ada logo
                        </span>

                        @endif

                    </td>


                    {{-- NAMA --}}
                    <td class="px-6 py-5 align-middle">

                        <div class="font-semibold text-[#3C2922]">
                            {{ $itemKlien->nama }}
                        </div>

                    </td>


                    {{-- AKSI --}}
                    <td class="px-6 py-5 align-middle">

                        <div class="flex items-center justify-center gap-2">

                            {{-- DETAIL --}}
                            <button
                                type="button"
                                onclick='openKlienDetailModal(@json($itemKlien))'
                                class="inline-flex items-center justify-center gap-1.5 min-w-[76px] px-3 py-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-md text-xs font-semibold transition">

                                <i class="fa-solid fa-eye text-[10px]"></i>
                                Detail

                            </button>


                            {{-- EDIT --}}
                            <a
                                href="{{ route('admin.berandas.klien.edit', $itemKlien->id) }}"
                                class="inline-flex items-center justify-center gap-1.5 min-w-[64px] px-3 py-2 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-md text-xs font-semibold transition">

                                <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                Edit

                            </a>


                            {{-- HAPUS --}}
                            <form
                                action="{{ route('admin.berandas.klien.destroy', $itemKlien->id) }}"
                                method="POST"
                                class="inline-block"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus klien ini?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center gap-1.5 min-w-[70px] px-3 py-2 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-md text-xs font-semibold transition">

                                    <i class="fa-solid fa-trash-can text-[10px]"></i>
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
    MODAL DETAIL HERO BANNER
========================================================== --}}
<div
    id="heroDetailModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">

    <div
        id="heroModalContent"
        class="bg-white w-full max-w-2xl rounded-xl shadow-xl overflow-hidden">

        <div class="px-6 py-4 bg-[#3C2922] text-white flex justify-between items-center">

            <h3 class="font-bold text-lg">
                Detail Hero Banner
            </h3>

            <button
                type="button"
                onclick="closeHeroDetailModal()"
                class="text-white/70 hover:text-white text-2xl">
                &times;
            </button>

        </div>


        <div class="p-6 space-y-5 max-h-[75vh] overflow-y-auto">

            <img
                id="detailHeroImage"
                src=""
                class="w-full h-64 object-cover rounded-lg border border-gray-200"
                alt="Hero Banner">


            <div>

                <span class="text-xs font-bold text-gray-400 block mb-1">
                    SLOGAN UTAMA
                </span>

                <div
                    id="detailHeroSlogan"
                    class="bg-gray-50 border border-gray-100 rounded-md p-3 text-sm font-semibold text-[#3C2922]">
                </div>

            </div>


            <div>

                <span class="text-xs font-bold text-gray-400 block mb-1">
                    SUB SLOGAN
                </span>

                <div
                    id="detailHeroSubSlogan"
                    class="bg-gray-50 border border-gray-100 rounded-md p-3 text-sm text-gray-600">
                </div>

            </div>

        </div>


        <div class="px-6 py-3 bg-gray-50 flex justify-end">

            <button
                type="button"
                onclick="closeHeroDetailModal()"
                class="inline-flex items-center justify-center min-w-[70px] px-4 py-2 bg-gray-600 text-white rounded-md text-xs font-semibold hover:bg-gray-700 transition">

                Tutup

            </button>

        </div>

    </div>

</div>



{{-- =========================================================
    MODAL DETAIL INFORMASI PERUSAHAAN
========================================================== --}}
<div
    id="informasiDetailModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">

    <div
        id="informasiModalContent"
        class="bg-white w-full max-w-2xl rounded-xl shadow-xl overflow-hidden">

        <div class="px-6 py-4 bg-[#3C2922] text-white flex justify-between items-center">

            <h3 class="font-bold text-lg">
                Detail Informasi Perusahaan
            </h3>

            <button
                type="button"
                onclick="closeInformasiDetailModal()"
                class="text-white/70 hover:text-white text-2xl">
                &times;
            </button>

        </div>


        <div class="p-6 space-y-5">

            <div>

                <span class="text-xs font-bold text-gray-400 block mb-1">
                    JUDUL
                </span>

                <div
                    id="detailInformasiJudul"
                    class="bg-gray-50 border border-gray-100 rounded-md p-3 text-sm font-semibold text-[#3C2922]">
                </div>

            </div>


            <div>

                <span class="text-xs font-bold text-gray-400 block mb-1">
                    DESKRIPSI
                </span>

                <div
                    id="detailInformasiDeskripsi"
                    class="bg-gray-50 border border-gray-100 rounded-md p-3 text-sm text-gray-600 leading-relaxed whitespace-pre-line">
                </div>

            </div>

        </div>


        <div class="px-6 py-3 bg-gray-50 flex justify-end">

            <button
                type="button"
                onclick="closeInformasiDetailModal()"
                class="inline-flex items-center justify-center min-w-[70px] px-4 py-2 bg-gray-600 text-white rounded-md text-xs font-semibold hover:bg-gray-700 transition">

                Tutup

            </button>

        </div>

    </div>

</div>



{{-- =========================================================
    MODAL DETAIL SLOGAN PERUSAHAAN
========================================================== --}}
<div
    id="sloganDetailModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">

    <div
        id="sloganModalContent"
        class="bg-white w-full max-w-2xl rounded-xl shadow-xl overflow-hidden">

        <div class="px-6 py-4 bg-[#3C2922] text-white flex justify-between items-center">

            <h3 class="font-bold text-lg">
                Detail Slogan Perusahaan
            </h3>

            <button
                type="button"
                onclick="closeSloganDetailModal()"
                class="text-white/70 hover:text-white text-2xl">
                &times;
            </button>

        </div>


        <div class="p-6 space-y-5 max-h-[75vh] overflow-y-auto">

            <img
                id="detailSloganImage"
                src=""
                class="w-full h-64 object-cover rounded-lg border border-gray-200"
                alt="Gambar Slogan">


            <div>

                <span class="text-xs font-bold text-gray-400 block mb-1">
                    SLOGAN
                </span>

                <div
                    id="detailSloganText"
                    class="bg-gray-50 border border-gray-100 rounded-md p-3 text-sm font-semibold text-[#3C2922]">
                </div>

            </div>


            <div>

                <span class="text-xs font-bold text-gray-400 block mb-1">
                    SUB SLOGAN
                </span>

                <div
                    id="detailSloganSub"
                    class="bg-gray-50 border border-gray-100 rounded-md p-3 text-sm text-gray-600">
                </div>

            </div>

        </div>


        <div class="px-6 py-3 bg-gray-50 flex justify-end">

            <button
                type="button"
                onclick="closeSloganDetailModal()"
                class="inline-flex items-center justify-center min-w-[70px] px-4 py-2 bg-gray-600 text-white rounded-md text-xs font-semibold hover:bg-gray-700 transition">

                Tutup

            </button>

        </div>

    </div>

</div>

{{-- =========================================================
    MODAL DETAIL STATISTIK
========================================================= --}}
<div
    id="statistikDetailModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">

    <div
        class="bg-white w-full max-w-lg rounded-xl shadow-xl overflow-hidden">

        {{-- HEADER --}}
        <div class="px-6 py-4 bg-[#3C2922] text-white flex items-center justify-between">

            <h3 class="font-bold text-lg">
                Detail Statistik Perusahaan
            </h3>

            <button
                type="button"
                onclick="closeStatistikDetailModal()"
                class="text-white/70 hover:text-white text-2xl font-bold">
                &times;
            </button>

        </div>

        {{-- CONTENT --}}
        <div class="p-6 space-y-5">

            {{-- NAMA --}}
            <div>
                <span class="text-xs font-bold text-gray-400 block mb-2">
                    NAMA STATISTIK
                </span>

                <div
                    id="detailStatistikNama"
                    class="bg-gray-50 border border-gray-100 rounded-md p-4 text-sm font-semibold text-[#3C2922]">
                    -
                </div>
            </div>

            {{-- NILAI --}}
            <div>
                <span class="text-xs font-bold text-gray-400 block mb-2">
                    NILAI
                </span>

                <div
                    id="detailStatistikNilai"
                    class="bg-gray-50 border border-gray-100 rounded-md p-4 text-lg font-bold text-[#3C2922]">
                    -
                </div>
            </div>

        </div>

        {{-- FOOTER --}}
        <div class="px-6 py-4 bg-gray-50 flex justify-end">

            <button
                type="button"
                onclick="closeStatistikDetailModal()"
                class="inline-flex items-center justify-center min-w-[70px] px-4 py-2 bg-gray-600 text-white rounded-md text-xs font-semibold hover:bg-gray-700 transition">

                Tutup

            </button>

        </div>

    </div>
</div>

{{-- =========================================================
    MODAL DETAIL LAYANAN
========================================================== --}}
<div
    id="layananDetailModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">

    <div
        id="layananModalContent"
        class="bg-white w-full max-w-2xl rounded-xl shadow-xl overflow-hidden">

        {{-- HEADER --}}
        <div class="px-6 py-4 bg-[#3C2922] text-white flex justify-between items-center">

            <h3 class="font-bold text-lg">
                Detail Layanan
            </h3>

            <button
                type="button"
                onclick="closeLayananDetailModal()"
                class="text-white/70 hover:text-white text-2xl">

                &times;

            </button>

        </div>


        {{-- ISI --}}
        <div class="p-6 space-y-5 max-h-[75vh] overflow-y-auto">

            {{-- GAMBAR --}}
            <div>

                <span class="text-xs font-bold text-gray-400 block mb-2">
                    GAMBAR LAYANAN
                </span>

                <img
                    id="detailLayananImage"
                    src=""
                    class="w-full h-64 object-cover rounded-lg border border-gray-200"
                    alt="Gambar Layanan">

                <div
                    id="detailLayananNoImage"
                    class="hidden w-full h-64 rounded-lg border border-dashed border-gray-300 bg-gray-50 items-center justify-center text-gray-400 text-sm">

                    Tidak ada gambar layanan.

                </div>

            </div>


            {{-- JUDUL --}}
            <div>

                <span class="text-xs font-bold text-gray-400 block mb-1">
                    JUDUL LAYANAN
                </span>

                <div
                    id="detailLayananJudul"
                    class="bg-gray-50 border border-gray-100 rounded-md p-3 text-sm font-semibold text-[#3C2922]">
                </div>

            </div>


            {{-- DESKRIPSI --}}
            <div>

                <span class="text-xs font-bold text-gray-400 block mb-1">
                    DESKRIPSI LAYANAN
                </span>

                <div
                    id="detailLayananDeskripsi"
                    class="bg-gray-50 border border-gray-100 rounded-md p-3 text-sm text-gray-600 leading-relaxed whitespace-pre-line">
                </div>

            </div>

        </div>


        {{-- FOOTER --}}
        <div class="px-6 py-3 bg-gray-50 flex justify-end">

            <button
                type="button"
                onclick="closeLayananDetailModal()"
                class="inline-flex items-center justify-center min-w-[70px] px-4 py-2 bg-gray-600 text-white rounded-md text-xs font-semibold hover:bg-gray-700 transition">

                Tutup

            </button>

        </div>

    </div>

</div>

{{-- =========================================================
    MODAL DETAIL TESTIMONI
========================================================== --}}
<div
    id="testimoniDetailModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">

    <div
        id="testimoniModalContent"
        class="bg-white w-full max-w-2xl rounded-xl shadow-xl overflow-hidden">

        {{-- HEADER --}}
        <div class="px-6 py-4 bg-[#3C2922] text-white flex justify-between items-center">

            <h3 class="font-bold text-lg">
                Detail Testimoni
            </h3>

            <button
                type="button"
                onclick="closeTestimoniDetailModal()"
                class="text-white/70 hover:text-white text-2xl">

                &times;

            </button>

        </div>


        {{-- ISI --}}
        <div class="p-6 max-h-[75vh] overflow-y-auto">

            {{-- GAMBAR --}}
            <div>

                <span class="text-xs font-bold text-gray-400 block mb-2">
                    GAMBAR TESTIMONI
                </span>

                <img
                    id="detailTestimoniImage"
                    src=""
                    class="w-full max-h-[500px] object-contain rounded-lg border border-gray-200 bg-gray-50"
                    alt="Gambar Testimoni">

                <div
                    id="detailTestimoniNoImage"
                    class="hidden w-full h-64 rounded-lg border border-dashed border-gray-300 bg-gray-50 items-center justify-center text-gray-400 text-sm">

                    Tidak ada gambar testimoni.

                </div>

            </div>

        </div>


        {{-- FOOTER --}}
        <div class="px-6 py-3 bg-gray-50 flex justify-end">

            <button
                type="button"
                onclick="closeTestimoniDetailModal()"
                class="inline-flex items-center justify-center min-w-[70px] px-4 py-2 bg-gray-600 text-white rounded-md text-xs font-semibold hover:bg-gray-700 transition">

                Tutup

            </button>

        </div>

    </div>

</div>
@endsection

{{-- =========================================================
    MODAL DETAIL KLIEN
========================================================== --}}
<div
    id="klienDetailModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">

    <div
        id="klienModalContent"
        class="bg-white w-full max-w-2xl rounded-xl shadow-xl overflow-hidden">

        {{-- HEADER --}}
        <div class="px-6 py-4 bg-[#3C2922] text-white flex justify-between items-center">

            <h3 class="font-bold text-lg">
                Detail Klien
            </h3>

            <button
                type="button"
                onclick="closeKlienDetailModal()"
                class="text-white/70 hover:text-white text-2xl">

                &times;

            </button>

        </div>


        {{-- ISI --}}
        <div class="p-6 space-y-5 max-h-[75vh] overflow-y-auto">

            {{-- LOGO KLIEN --}}
            <div>

                <span class="text-xs font-bold text-gray-400 block mb-2">
                    LOGO KLIEN
                </span>

                <img
                    id="detailKlienImage"
                    src=""
                    class="w-full h-64 object-contain rounded-lg border border-gray-200 bg-gray-50 p-4"
                    alt="Logo Klien">

                <div
                    id="detailKlienNoImage"
                    class="hidden w-full h-64 rounded-lg border border-dashed border-gray-300 bg-gray-50 items-center justify-center text-gray-400 text-sm">

                    Tidak ada logo klien.

                </div>

            </div>


            {{-- NAMA KLIEN --}}
            <div>

                <span class="text-xs font-bold text-gray-400 block mb-1">
                    NAMA KLIEN
                </span>

                <div
                    id="detailKlienNama"
                    class="bg-gray-50 border border-gray-100 rounded-md p-3 text-sm font-semibold text-[#3C2922]">

                </div>

            </div>

        </div>


        {{-- FOOTER --}}
        <div class="px-6 py-3 bg-gray-50 flex justify-end">

            <button
                type="button"
                onclick="closeKlienDetailModal()"
                class="inline-flex items-center justify-center min-w-[70px] px-4 py-2 bg-gray-600 text-white rounded-md text-xs font-semibold hover:bg-gray-700 transition">

                Tutup

            </button>

        </div>

    </div>

</div>

@push('scripts')

<script>
    /* =========================================================
       STORAGE URL
    ========================================================== */

    const storageUrl = "{{ asset('storage') }}/";


    /* =========================================================
       HELPER BUKA MODAL
    ========================================================== */

    function openModal(modal) {

        modal.classList.remove('hidden');

        modal.classList.add('flex');

        document.body.classList.add('overflow-hidden');

    }


    /* =========================================================
       HELPER TUTUP MODAL
    ========================================================== */

    function closeModal(modal) {

        modal.classList.add('hidden');

        modal.classList.remove('flex');

        document.body.classList.remove('overflow-hidden');

    }



    /* =========================================================
       HERO BANNER
    ========================================================== */

    function openHeroDetailModal(item) {

        const modal = document.getElementById('heroDetailModal');

        const image = document.getElementById('detailHeroImage');

        const slogan = document.getElementById('detailHeroSlogan');

        const subSlogan = document.getElementById('detailHeroSubSlogan');


        slogan.textContent = item.slogan_utama ?? '-';

        subSlogan.textContent = item.sub_slogan ?? '-';


        if (item.gambar_hero) {

            image.src = storageUrl + item.gambar_hero;

            image.classList.remove('hidden');

        } else {

            image.removeAttribute('src');

            image.classList.add('hidden');

        }


        openModal(modal);

    }


    function closeHeroDetailModal() {

        closeModal(
            document.getElementById('heroDetailModal')
        );

    }



    /* =========================================================
       INFORMASI PERUSAHAAN
    ========================================================== */

    function openInformasiDetailModal(item) {

        const modal = document.getElementById('informasiDetailModal');

        document.getElementById('detailInformasiJudul').textContent =
            item.judul ?? '-';

        document.getElementById('detailInformasiDeskripsi').textContent =
            item.deskripsi ?? '-';


        openModal(modal);

    }


    function closeInformasiDetailModal() {

        closeModal(
            document.getElementById('informasiDetailModal')
        );

    }



    /* =========================================================
       SLOGAN PERUSAHAAN
    ========================================================== */

    function openSloganDetailModal(item) {

        const modal = document.getElementById('sloganDetailModal');

        const image = document.getElementById('detailSloganImage');

        document.getElementById('detailSloganText').textContent =
            item.slogan ?? '-';

        document.getElementById('detailSloganSub').textContent =
            item.sub_slogan ?? '-';


        if (item.gambar) {

            image.src = storageUrl + item.gambar;

            image.classList.remove('hidden');

        } else {

            image.removeAttribute('src');

            image.classList.add('hidden');

        }


        openModal(modal);

    }


    function closeSloganDetailModal() {

        closeModal(
            document.getElementById('sloganDetailModal')
        );

    }

    /* =========================================================
   STATISTIK PERUSAHAAN
========================================================= */

    function openStatistikDetailModal(item) {

        const modal = document.getElementById('statistikDetailModal');

        const nama = document.getElementById('detailStatistikNama');
        const nilai = document.getElementById('detailStatistikNilai');

        if (!modal) {
            console.error('Modal Statistik tidak ditemukan.');
            return;
        }

        if (!nama || !nilai) {
            console.error('Elemen detail Statistik tidak ditemukan.');
            return;
        }

        nama.textContent = item.nama ?? '-';
        nilai.textContent = item.nilai ?? '-';

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        document.body.classList.add('overflow-hidden');
    }


    function closeStatistikDetailModal() {

        const modal = document.getElementById('statistikDetailModal');

        if (!modal) {
            return;
        }

        modal.classList.add('hidden');
        modal.classList.remove('flex');

        document.body.classList.remove('overflow-hidden');
    }
    /* =========================================================
       LAYANAN
    ========================================================== */

    function openLayananDetailModal(item) {

        const modal = document.getElementById('layananDetailModal');

        const image = document.getElementById('detailLayananImage');

        const noImage = document.getElementById('detailLayananNoImage');


        document.getElementById('detailLayananJudul').textContent =
            item.judul ?? '-';

        document.getElementById('detailLayananDeskripsi').textContent =
            item.deskripsi ?? '-';


        if (item.gambar) {

            image.src = storageUrl + item.gambar;

            image.classList.remove('hidden');

            noImage.classList.add('hidden');

            noImage.classList.remove('flex');

        } else {

            image.removeAttribute('src');

            image.classList.add('hidden');

            noImage.classList.remove('hidden');

            noImage.classList.add('flex');

        }


        openModal(modal);

    }


    function closeLayananDetailModal() {

        closeModal(
            document.getElementById('layananDetailModal')
        );

    }

    /* =========================================================
   TESTIMONI
========================================================== */

    function openTestimoniDetailModal(item) {

        const modal = document.getElementById('testimoniDetailModal');

        const image = document.getElementById('detailTestimoniImage');

        const noImage = document.getElementById('detailTestimoniNoImage');


        if (item.gambar) {

            image.src = storageUrl + item.gambar;

            image.classList.remove('hidden');

            noImage.classList.add('hidden');
            noImage.classList.remove('flex');

        } else {

            image.removeAttribute('src');

            image.classList.add('hidden');

            noImage.classList.remove('hidden');
            noImage.classList.add('flex');

        }


        openModal(modal);

    }


    function closeTestimoniDetailModal() {

        closeModal(
            document.getElementById('testimoniDetailModal')
        );

    }


    /* =========================================================
   KLIEN
========================================================== */

    function openKlienDetailModal(item) {

        const modal = document.getElementById('klienDetailModal');

        const image = document.getElementById('detailKlienImage');

        const noImage = document.getElementById('detailKlienNoImage');


        // NAMA KLIEN
        document.getElementById('detailKlienNama').textContent =
            item.nama ?? '-';


        // LOGO KLIEN
        if (item.logo) {

            image.src = storageUrl + item.logo;

            image.classList.remove('hidden');

            noImage.classList.add('hidden');
            noImage.classList.remove('flex');

        } else {

            image.removeAttribute('src');

            image.classList.add('hidden');

            noImage.classList.remove('hidden');
            noImage.classList.add('flex');

        }


        // BUKA MODAL
        openModal(modal);

    }


    function closeKlienDetailModal() {

        closeModal(
            document.getElementById('klienDetailModal')
        );

    }



    /* =========================================================
       KLIK BACKDROP UNTUK MENUTUP MODAL
    ========================================================== */

    document.addEventListener('click', function(e) {

        const modals = [

            document.getElementById('heroDetailModal'),
            document.getElementById('informasiDetailModal'),
            document.getElementById('sloganDetailModal'),
            document.getElementById('layananDetailModal'),
            document.getElementById('statistikDetailModal'),
            document.getElementById('testimoniDetailModel'),
            document.getElementById('klienDetailModel')

        ];

        modals.forEach(function(modal) {

            if (
                modal &&
                e.target === modal
            ) {
                closeModal(modal);
            }
        });
    });

    /* =========================================================
       ESC UNTUK MENUTUP MODAL
    ========================================================== */

    document.addEventListener('keydown', function(e) {

        if (e.key !== 'Escape') {
            return;
        }


        const modals = [

            document.getElementById('heroDetailModal'),
            document.getElementById('informasiDetailModal'),
            document.getElementById('sloganDetailModal'),
            document.getElementById('layananDetailModal'),
            document.getElementById('statistikDetailModal'),
            document.getElementById('testimoniDetaiModal'),
            document.getElementById('klienDetaiModal')

        ];

        modals.forEach(function(modal) {

            if (
                modal &&
                !modal.classList.contains('hidden')
            ) {
                closeModal(modal);
            }
        });
    });
</script>

@endpush