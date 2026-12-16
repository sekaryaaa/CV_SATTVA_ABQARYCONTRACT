@extends('layouts.user')

@section('title', 'Proyek Konstruksi - SATTVA Architecture')

@section('content')

{{-- =========================================================
     HEADER & PORTFOLIO
========================================================= --}}
<section class="pt-20 md:pt-24 pb-20 bg-blueprint border-b border-[#EFE9E4]">

    <div class="max-w-6xl mx-auto px-6">

        {{-- =====================================================
             BACK BUTTON
        ====================================================== --}}
        <div class="mb-10 flex justify-left">

            <a href="{{ url()->previous() == url()->current()
                        ? route('user.proyek')
                        : url()->previous() }}"
                class="inline-flex items-center gap-2
                       text-xs font-bold
                       text-[#3C2922]
                       hover:text-[#C8A165]
                       transition duration-200
                       bg-white
                       px-5 py-2.5
                       border border-[#EFE9E4]
                       shadow-sm
                       tracking-wider
                       uppercase">

                <i class="fa-solid fa-arrow-left"></i>

                Kembali

            </a>

        </div>


        {{-- =====================================================
             PAGE TITLE
        ====================================================== --}}
        <div class="text-center mb-12">

            <span class="text-xs uppercase
                         font-extrabold
                         tracking-[0.2em]
                         text-[#A67844]">

                KATEGORI PORTOFOLIO

            </span>


            <div class="flex items-center justify-center
                        gap-5 mt-4">

                {{-- GARIS KIRI --}}
                <div class="hidden sm:block
                            w-12 h-[1.5px]
                            bg-[#C8A165]">
                </div>


                <h1 class="text-3xl md:text-5xl
                           font-black
                           text-[#3C2922]
                           uppercase
                           tracking-wide">

                    Konstruksi

                </h1>


                {{-- GARIS KANAN --}}
                <div class="hidden sm:block
                            w-12 h-[1.5px]
                            bg-[#C8A165]">
                </div>

            </div>

        </div>


        {{-- =====================================================
             FILTER TABS
        ====================================================== --}}
        <div class="flex flex-wrap
                    justify-center
                    gap-2
                    mb-14">

            {{-- SEMUA --}}
            <a href="{{ route('user.proyek.kontruksi') }}"
                class="px-5 py-3
                       text-xs font-bold
                       uppercase tracking-wider
                       border transition duration-200
                {{ request('jenis') == null
                    ? 'bg-[#3C2922] text-[#F7F3EE] border-[#3C2922]'
                    : 'bg-white text-[#3C2922] border-[#E5DED7] hover:border-[#C8A165] hover:text-[#A67844]' }}">

                Semua

            </a>


            {{-- JENIS PROYEK --}}
            @foreach ($listJenis as $item)

            <a href="{{ route('user.proyek.kontruksi', ['jenis' => $item]) }}"
                class="px-5 py-3
                           text-xs font-bold
                           uppercase tracking-wider
                           border transition duration-200
                    {{ request('jenis') == $item
                        ? 'bg-[#3C2922] text-[#F7F3EE] border-[#3C2922]'
                        : 'bg-white text-[#3C2922] border-[#E5DED7] hover:border-[#C8A165] hover:text-[#A67844]' }}">

                {{ $item }}

            </a>

            @endforeach

        </div>


        {{-- =====================================================
             PROJECT GRID
        ====================================================== --}}
        <div class="grid grid-cols-1 md:grid-cols-2
                    gap-8
                    max-w-5xl
                    mx-auto">

            @forelse ($proyek as $item)

            <a href="{{ route('user.proyek.proyek_detail', $item->proyek_id) }}"
                class="group block w-full
                           bg-[#3C2922]
                           border border-[#C8A165]
                           overflow-hidden
                           transition duration-300
                           hover:-translate-y-1
                           hover:shadow-lg
                           relative">


                {{-- CORNER DECORATION --}}
                <div class="absolute
                                -top-[1px]
                                -left-[1px]
                                w-3 h-3
                                border-t
                                border-l
                                border-[#C8A165]
                                z-10">
                </div>


                {{-- =================================================
                         IMAGE
                    ================================================== --}}
                <div class="aspect-video
                                w-full
                                overflow-hidden
                                bg-gray-100">

                    <img src="{{ asset('storage/' . $item->gambarproyek) }}"
                        class="w-full h-full
                                   object-cover
                                   transition-transform
                                   duration-700
                                   group-hover:scale-105"
                        alt="{{ $item->namaproyek }}">

                </div>


                {{-- =================================================
                         PROJECT INFORMATION
                    ================================================== --}}
                <div class="p-7 md:p-8
                                text-left
                                text-white">


                    {{-- JENIS --}}
                    <div class="flex items-center
                                    justify-between
                                    gap-4
                                    mb-2">

                        <span class="text-[9px]
                                         font-bold
                                         uppercase
                                         tracking-[0.2em]
                                         text-[#C8A165]">

                            {{ $item->jenis }}

                        </span>


                        <i class="fa-solid
                                      fa-arrow-up-right-from-square
                                      text-[10px]
                                      text-[#C8A165]
                                      opacity-0
                                      group-hover:opacity-100
                                      transition duration-300">
                        </i>

                    </div>


                    {{-- NAMA PROYEK --}}
                    <h3 class="text-xl md:text-2xl
                                   font-black
                                   uppercase
                                   tracking-wide
                                   group-hover:text-[#C8A165]
                                   transition duration-200">

                        {{ $item->namaproyek }}

                    </h3>


                    {{-- GARIS --}}
                    <div class="w-10 h-[1px]
                                    bg-[#C8A165]
                                    my-4">
                    </div>


                    {{-- DESKRIPSI --}}
                    <p class="text-gray-300
                                  text-xs md:text-sm
                                  leading-relaxed
                                  line-clamp-2">

                        {{ $item->deskripsi }}

                    </p>


                    {{-- LOKASI --}}
                    <p class="text-gray-400
                                  text-xs
                                  mt-5
                                  flex items-center
                                  gap-2">

                        <i class="fa-solid
                                      fa-location-dot
                                      text-[#C8A165]">
                        </i>

                        {{ $item->lokasi }}

                    </p>

                </div>

            </a>

            @empty

            {{-- =================================================
                     EMPTY STATE
                ================================================== --}}
            <div class="md:col-span-2
                            text-center
                            py-16">

                <div class="inline-flex
                                items-center
                                justify-center
                                w-14 h-14
                                border
                                border-[#C8A165]
                                text-[#C8A165]
                                mb-5">

                    <i class="fa-solid fa-folder-open"></i>

                </div>


                <h3 class="text-lg
                               font-bold
                               text-[#3C2922]
                               uppercase">

                    Belum Ada Proyek

                </h3>


                <p class="text-sm
                              text-gray-500
                              mt-2">

                    Belum terdapat proyek pada kategori ini.

                </p>

            </div>

            @endforelse

        </div>

    </div>

</section>



{{-- =========================================================
     MAP COVERAGE
========================================================= --}}
<section class="py-20 md:py-24 bg-white">

    <div class="max-w-4xl mx-auto px-6 text-center">


        {{-- LABEL --}}
        <span class="text-xs uppercase
                     font-extrabold
                     tracking-[0.2em]
                     text-[#A67844]">

            WILAYAH PROYEK

        </span>


        {{-- TITLE --}}
        <h2 class="text-3xl md:text-4xl
                   font-black
                   text-[#3C2922]
                   mt-3
                   uppercase
                   tracking-wide">

            SUKABUMI

        </h2>


        {{-- DECORATION --}}
        <div class="w-12 h-[1.5px]
                    bg-[#C8A165]
                    mx-auto
                    my-6">
        </div>


        {{-- DESCRIPTION --}}
        <p class="text-xs md:text-sm
                  text-gray-500
                  max-w-lg
                  mx-auto
                  mb-10
                  leading-relaxed">

            Kami aktif mengerjakan berbagai proyek residensial
            dan komersial eksklusif di Sukabumi dan sekitarnya.

        </p>


        {{-- =====================================================
             MAP
        ====================================================== --}}
        <div class="w-full
                    max-w-3xl
                    mx-auto
                    border border-[#C8A165]
                    bg-[#F7F3EE]
                    relative
                    aspect-[2/1]
                    overflow-hidden">


            {{-- MAP IMAGE --}}
            <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?auto=format&fit=crop&w=1000&q=80"
                class="absolute inset-0
                       w-full h-full
                       object-cover
                       opacity-10
                       filter sepia"
                alt="Sukabumi Map Background">


            {{-- OVERLAY --}}
            <div class="absolute inset-0
                        bg-[#F7F3EE]/30
                        z-10
                        pointer-events-none">
            </div>


            {{-- MAP CONTENT --}}
            <div class="relative z-20
                        h-full
                        flex flex-col
                        items-center
                        justify-center
                        text-center">

                <p class="text-3xl md:text-4xl
                          font-black
                          text-[#6B4423]
                          tracking-wide">

                    SUKABUMI

                </p>


                <div class="w-8 h-[1px]
                            bg-[#C8A165]
                            my-3">
                </div>


                <p class="text-[9px]
                          text-[#A67844]
                          font-bold
                          tracking-[0.2em]
                          uppercase">

                    Pusat Layanan Utama SATTVA

                </p>

            </div>

        </div>

    </div>

</section>

@endsection