@extends('layouts.user')

@section('title', 'Profil Perusahaan - SATTVA Architecture')

@section('content')

{{-- Hero Section --}}
<section class="pt-28 pb-16 bg-[#F7F3EE]/40 border-b border-[#EFE9E4]">
    <div class="max-w-5xl mx-auto text-center px-4">
        <span class="text-xs uppercase font-extrabold tracking-widest text-[#A67844]">TENTANG SATTVA</span>
        <h1 class="text-4xl md:text-5xl font-black text-[#3C2922] mt-2 mb-4 uppercase tracking-wider">Merangkai Kisah</h1>
        <div class="w-16 h-[1.5px] bg-[#C8A165] mx-auto mb-6"></div>
        <p class="text-gray-600 max-w-2xl mx-auto text-xs sm:text-sm tracking-wide leading-relaxed text-justify sm:text-center">
            Mewujudkan mimpi desain dan konstruksi Anda dengan komitmen profesionalisme tinggi melalui pendekatan structural linear yang mewah dan estetis.
        </p>
    </div>
</section>

{{-- Sejarah Perusahaan with Gold Double Frame & Wood Overlap --}}
<section class="py-20 bg-white border-b border-[#EFE9E4]">
    <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-5 wood-block-container text-left p-8 z-20 rounded-lg shadow-md bg-[#3C2922] relative">
            <div class="absolute -top-[1px] -left-[1px] w-2.5 h-2.5 border-t border-l border-[#C8A165]"></div>
            <span class="text-[9px] font-bold text-[#C8A165] uppercase tracking-widest block mb-2">PERJALANAN KAMI</span>
            <h2 class="text-2xl font-black text-white uppercase tracking-wide mb-4">
                Sejarah Perusahaan
            </h2>
            <div class="w-12 h-[1px] bg-gray-500 mb-4"></div>
            <p class="text-gray-300 text-xs leading-relaxed text-justify whitespace-pre-line">
                {{ $data->sejarah }}
            </p>
        </div>

        <div class="lg:col-span-7 flex justify-center py-6">
            <div class="gold-frame-double w-full max-w-lg aspect-video overflow-hidden rounded-lg shadow-sm border border-gray-100">
                <img src="{{ asset('storage/' . $data->foto_sejarah) }}"
                    class="w-full h-full object-cover rounded-lg"
                    alt="Foto Sejarah Perusahaan">
            </div>
        </div>
    </div>
</section>

{{-- Visi & Misi --}}
<section class="py-20 md:py-24 bg-blueprint border-b border-[#EFE9E4]">
    <div class="max-w-6xl mx-auto px-6">

        {{-- Heading --}}
        <div class="mb-12 md:mb-16">
            <span class="text-xs uppercase font-extrabold tracking-widest text-[#A67844]">
                TENTANG SATTVA
            </span>

            <div class="flex items-center gap-5 mt-3">
                <h2 class="text-2xl md:text-3xl font-black uppercase tracking-wide text-[#111827]">
                    Visi & Misi
                </h2>

                <div class="w-14 h-[1px] bg-[#C8A165]"></div>
            </div>
        </div>

        {{-- Content --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16">

            {{-- VISI --}}
            <div class="lg:col-span-5 lg:border-r lg:border-[#D8C7AE] lg:pr-12">

                <span class="text-xs uppercase font-bold tracking-[0.2em] text-[#A67844]">
                    Visi
                </span>

                <div class="w-8 h-[1px] bg-[#C8A165] mt-4 mb-6"></div>

                <p class="text-sm md:text-base text-gray-700 leading-relaxed text-justify">
                    Menjadi studio arsitektur dan konstruksi terkemuka yang memadukan
                    kemewahan struktural linear dengan efisiensi spasial, guna mewujudkan
                    hunian yang berkarakter, estetis, dan bernilai investasi tinggi.
                </p>

            </div>


            {{-- MISI --}}
            <div class="lg:col-span-7">

                <span class="text-xs uppercase font-bold tracking-[0.2em] text-[#A67844]">
                    Misi
                </span>

                <div class="w-8 h-[1px] bg-[#C8A165] mt-4 mb-6"></div>

                <div class="space-y-6">

                    <div class="flex gap-5">
                        <span class="text-sm font-bold text-[#C8A165] pt-0.5">
                            01
                        </span>

                        <p class="text-sm md:text-base text-gray-700 leading-relaxed text-justify">
                            Menyediakan layanan perancangan arsitektur premium
                            dengan pendekatan detail yang presisi dan personal.
                        </p>
                    </div>

                    <div class="flex gap-5">
                        <span class="text-sm font-bold text-[#C8A165] pt-0.5">
                            02
                        </span>

                        <p class="text-sm md:text-base text-gray-700 leading-relaxed text-justify">
                            Menjamin kualitas pelaksanaan konstruksi dan renovasi
                            melalui standardisasi material terbaik serta manajemen
                            proyek yang transparan.
                        </p>
                    </div>

                    <div class="flex gap-5">
                        <span class="text-sm font-bold text-[#C8A165] pt-0.5">
                            03
                        </span>

                        <p class="text-sm md:text-base text-gray-700 leading-relaxed text-justify">
                            Menciptakan keselarasan antara estetika bangunan modern
                            dengan elemen lanskap hijau terstruktur di setiap karya.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

{{-- Section Makna Nama & Logo --}}
<section class="py-24 bg-white border-b border-[#EFE9E4]">
    <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-12 gap-16 items-center">
        <div class="md:col-span-4 flex justify-center py-6">
            <div class="gold-frame-double p-6 max-w-[240px] aspect-square flex items-center justify-center rounded-lg border border-gray-150 shadow-xs bg-white">
                <img src="{{ asset('storage/' . $data->foto_logo) }}" class="w-full h-auto object-contain rounded-md" alt="Logo CV Sattva">
            </div>
        </div>
        <div class="md:col-span-8 space-y-6 text-left">
            <span class="text-xs uppercase font-extrabold tracking-widest text-[#A67844]">IDENTITAS MEREK</span>
            <h2 class="text-3xl font-black text-[#111827] uppercase tracking-wide">
                Makna Nama & Logo
            </h2>
            <div class="w-12 h-[1.5px] bg-[#C8A165]"></div>
            <p class="text-gray-650 leading-relaxed text-xs sm:text-sm text-justify whitespace-pre-line">
                Nama <strong>SATTVA</strong> {{ $data->maknalogo }}
            </p>
        </div>
    </div>
</section>

{{-- =========================================================
     SECTION LAYANAN
========================================================= --}}
<section id="layanan" class="py-24 bg-[#F7F3EE]/30">

    <div class="max-w-6xl mx-auto px-6 text-center">

        {{-- =====================================================
             HEADER
        ====================================================== --}}
        <div class="space-y-3 mb-12">

            <span class="text-xs uppercase font-extrabold tracking-widest text-[#A67844]">
                LAYANAN KAMI
            </span>

            <h2 class="text-3xl md:text-4xl font-black text-[#111827] uppercase tracking-wide">
                APA YANG KAMI KUASAI
            </h2>

            <div class="w-12 h-[1.5px] bg-[#C8A165] mx-auto"></div>

        </div>


        {{-- =====================================================
             GRID LAYANAN
             3 KOLOM = 3 ATAS + 3 BAWAH
        ====================================================== --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 max-w-6xl mx-auto">
            @if(isset($layanan) && $layanan->count())

            @foreach($layanan as $item)

            {{-- =================================================
                         CARD LAYANAN
                    ================================================== --}}
            <div
                class="bg-white p-8 border border-gray-100 shadow-sm rounded-lg
                               text-left flex flex-col
                               hover:border-[#C8A165]
                               hover:shadow-md
                               transition-all duration-300
                               min-h-[220px]
                               relative group">

                {{-- Dekorasi sudut --}}
                <div
                    class="absolute -top-[1px] -left-[1px]
                                   w-4 h-4
                                   border-t-2 border-l-2
                                   border-[#C8A165]
                                   opacity-0
                                   group-hover:opacity-100
                                   transition duration-300
                                   rounded-tl-md">
                </div>


                {{-- =================================================
                             GAMBAR LAYANAN
                        ================================================== --}}
                <div class="w-16 h-16 mb-5 flex items-center justify-start">

                    @if($item->gambar)

                    <img
                        src="{{ asset('storage/' . $item->gambar) }}"
                        alt="{{ $item->judul }}"
                        class="w-16 h-16 object-contain
                                           group-hover:scale-110
                                           transition duration-300">

                    @else

                    <div
                        class="w-16 h-16 flex items-center justify-center
                                           border border-[#C8A165]
                                           rounded-md">

                        <i class="fa-solid fa-image text-2xl text-[#C8A165]"></i>

                    </div>

                    @endif

                </div>


                {{-- =================================================
                             JUDUL LAYANAN
                        ================================================== --}}
                <h3
                    class="text-lg font-bold
                                   text-[#111827]
                                   uppercase
                                   tracking-wide
                                   mb-2">

                    {{ $item->judul }}

                </h3>


                {{-- =================================================
                             DESKRIPSI LAYANAN
                        ================================================== --}}
                <p
                    class="text-gray-500
                                   text-xs sm:text-sm
                                   leading-relaxed
                                   text-justify">

                    {{ $item->deskripsi }}

                </p>

            </div>

            @endforeach

            @else

            {{-- =================================================
                     JIKA DATA LAYANAN KOSONG
                ================================================== --}}
            <div class="col-span-1 sm:col-span-2 lg:col-span-3 py-10">

                <div class="text-center">

                    <div
                        class="w-16 h-16 mx-auto mb-4
                                   flex items-center justify-center
                                   border border-[#C8A165]
                                   rounded-md">

                        <i class="fa-solid fa-layer-group text-2xl text-[#C8A165]"></i>

                    </div>

                    <p class="text-sm text-gray-500">
                        Layanan belum tersedia.
                    </p>

                </div>

            </div>

            @endif

        </div>

    </div>

</section>

@endsection