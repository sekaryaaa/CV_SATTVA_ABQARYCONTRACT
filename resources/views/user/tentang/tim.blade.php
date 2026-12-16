@extends('layouts.user')

@section('title', 'Tim Kami - SATTVA Architecture')

@section('content')

{{-- =========================================================
     SECTION: HERO
========================================================= --}}
<section class="pt-28 pb-12 bg-white border-b border-gray-100">

  <div class="max-w-3xl mx-auto text-center px-4">

    <span
      class="text-xs
                   uppercase
                   font-extrabold
                   tracking-widest
                   text-[#A67844]">

      TIM SATTVA

    </span>

    <h1
      class="text-4xl
                   font-black
                   text-[#3C2922]
                   mt-2
                   mb-3
                   tracking-wide
                   uppercase">

      Kenali tim di balik karya kami

    </h1>

    <div
      class="w-16
                   h-[1.5px]
                   bg-[#C8A165]
                   mx-auto
                   mb-4">
    </div>

    <p
      class="text-gray-600
                   text-xs
                   sm:text-sm">

      Tim profesional yang berpengalaman, kreatif, dan berdedikasi
      untuk memberikan hasil arsitektur terbaik.

    </p>

  </div>

</section>



{{-- =========================================================
     1. FOTO UTAMA
========================================================= --}}
@if($fotoUtama)

<section
  class="py-20
           bg-white
           border-b
           border-[#EFE9E4]">

  <div class="max-w-6xl mx-auto px-6">

    {{-- FOTO UTAMA --}}
    <div
      class="max-w-5xl
                   mx-auto
                   overflow-hidden
                   bg-gray-100
                   border
                   border-[#E8DED4]">

      <img
        src="{{ asset('storage/' . $fotoUtama->foto) }}"
        alt="Foto Utama Tim SATTVA"
        class="w-full
                       h-[350px]
                       md:h-[450px]
                       lg:h-[550px]
                       object-cover
                       hover:scale-105
                       transition-transform
                       duration-700">

    </div>

  </div>

</section>

@endif



{{-- =========================================================
     2. FOTO KARYAWAN / TIM
========================================================= --}}
<section
  class="py-24
           bg-blueprint
           border-b
           border-[#EFE9E4]">

  <div class="max-w-6xl mx-auto px-6">


    {{-- HEADER --}}
    <div class="text-center mb-14">

      <span
        class="text-[10px]
                       uppercase
                       font-bold
                       tracking-[0.3em]
                       text-[#A67844]">

        OUR TEAM

      </span>

      <h2
        class="text-3xl
                       md:text-4xl
                       font-black
                       text-[#3C2922]
                       mt-2
                       uppercase
                       tracking-wide">

        Tim Profesional SATTVA

      </h2>

      <div
        class="w-16
                       h-[1.5px]
                       bg-[#C8A165]
                       mx-auto
                       mt-4
                       mb-4">
      </div>

      <p
        class="max-w-2xl
                       mx-auto
                       text-xs
                       sm:text-sm
                       text-gray-600">

        Kenali para profesional yang berada di balik setiap
        proses dan karya SATTVA Architecture.

      </p>

    </div>



    {{-- =================================================
             GABUNGKAN CEO + KARYAWAN
        ================================================== --}}
    @php

    $allMembers = collect();

    if ($CEO) {
    $allMembers->push($CEO);
    }

    foreach ($karyawan as $k) {
    $allMembers->push($k);
    }

    @endphp



    {{-- =================================================
             GRID KARYAWAN
        ================================================== --}}
    <div
      class="grid
                   grid-cols-1
                   md:grid-cols-2
                   lg:grid-cols-3
                   gap-10
                   lg:gap-14">


      @foreach ($allMembers as $index => $orang)

      @php

      $staggerClass = '';

      if ($index % 3 == 1) {
      $staggerClass = 'lg:translate-y-8';
      }

      elseif ($index % 3 == 2) {
      $staggerClass = 'lg:translate-y-16';
      }

      @endphp


      {{-- CARD --}}
      <div
        class="group
                           {{ $staggerClass }}
                           transition-transform
                           duration-500">


        <div
          class="gold-frame-double
                               flex
                               flex-col
                               justify-between
                               h-full
                               bg-white
                               relative">


          {{-- ACCENT --}}
          <div
            class="absolute
                                   -top-[1px]
                                   -left-[1px]
                                   w-3
                                   h-3
                                   border-t
                                   border-l
                                   border-[#C8A165]
                                   z-30">
          </div>

          <div
            class="absolute
                                   -bottom-[1px]
                                   -right-[1px]
                                   w-3
                                   h-3
                                   border-b
                                   border-r
                                   border-[#C8A165]
                                   z-30">
          </div>



          {{-- =================================================
                             FOTO KARYAWAN
                        ================================================== --}}
          <div
            class="aspect-[3/4]
                                   w-full
                                   overflow-hidden
                                   bg-gray-50
                                   border
                                   border-gray-150">

            @if($orang->foto)

            <img
              src="{{ asset('storage/' . $orang->foto) }}"
              alt="{{ $orang->nama }}"
              class="w-full
                                           h-full
                                           object-cover
                                           group-hover:scale-105
                                           transition
                                           duration-500">

            @else

            <div
              class="w-full
                                           h-full
                                           flex
                                           items-center
                                           justify-center
                                           text-gray-400
                                           bg-gray-100
                                           font-medium">

              No Photo

            </div>

            @endif

          </div>



          {{-- =================================================
                             NAMA + JABATAN
                        ================================================== --}}
          <div
            class="p-6
                                   bg-white
                                   border-t
                                   border-gray-100
                                   flex
                                   items-center
                                   justify-between
                                   text-left">

            <div>

              <h3
                class="text-sm
                                           font-black
                                           text-[#111827]
                                           uppercase
                                           tracking-wide
                                           truncate
                                           max-w-[180px]">

                {{ $orang->nama }}

              </h3>

              <p
                class="text-[10px]
                                           text-gray-500
                                           uppercase
                                           tracking-widest
                                           mt-1
                                           font-semibold
                                           truncate">

                {{ $orang->jabatan }}

              </p>

            </div>


            <div
              class="w-6
                                       h-6
                                       border
                                       border-gray-200
                                       text-gray-400
                                       group-hover:border-[#C8A165]
                                       group-hover:text-[#C8A165]
                                       flex
                                       items-center
                                       justify-center
                                       text-xs
                                       transition-colors
                                       duration-300">

              <i class="fa-solid fa-arrow-right-long"></i>

            </div>

          </div>



          {{-- =================================================
                             HOVER PANEL
                        ================================================== --}}
          <div
            class="absolute
                                   inset-0
                                   bg-[#6B4423]/95
                                   opacity-0
                                   group-hover:opacity-100
                                   transition-all
                                   duration-300
                                   flex
                                   flex-col
                                   justify-between
                                   p-6
                                   z-40">


            <div
              class="text-left
                                       space-y-2">

              <span
                class="text-[9px]
                                           font-bold
                                           text-[#C8A165]
                                           uppercase
                                           tracking-widest
                                           block">

                {{ $orang->tim ?? 'TIM AHLI' }}

              </span>


              <h3
                class="text-base
                                           font-black
                                           text-white
                                           leading-tight
                                           uppercase
                                           tracking-wider">

                {{ $orang->nama }}

              </h3>


              <p
                class="text-xs
                                           font-semibold
                                           text-gray-300">

                {{ $orang->jabatan }}

              </p>


              <div
                class="w-8
                                           h-[1px]
                                           bg-[#C8A165]
                                           my-2">
              </div>


              @if($orang->pengalaman)

              <p
                class="text-[10px]
                                               text-gray-300
                                               leading-relaxed
                                               italic">

                Exp: {{ $orang->pengalaman }}

              </p>

              @endif

            </div>



            {{-- SOCIAL MEDIA --}}
            <div
              class="flex
                                       items-center
                                       gap-3
                                       border-t
                                       border-gray-700/60
                                       pt-4">


              @if($orang->instagram)

              <a
                href="https://instagram.com/{{ trim($orang->instagram, '@') }}"
                target="_blank"
                class="w-8
                                               h-8
                                               bg-white/10
                                               hover:bg-[#C8A165]
                                               hover:text-[#111827]
                                               text-white
                                               flex
                                               items-center
                                               justify-center
                                               transition-all
                                               duration-300">

                <i class="fab fa-instagram text-xs"></i>

              </a>

              @endif



              @if($orang->linkedin)

              <a
                href="{{ $orang->linkedin }}"
                target="_blank"
                class="w-8
                                               h-8
                                               bg-white/10
                                               hover:bg-[#C8A165]
                                               hover:text-[#111827]
                                               text-white
                                               flex
                                               items-center
                                               justify-center
                                               transition-all
                                               duration-300">

                <i class="fab fa-linkedin-in text-xs"></i>

              </a>

              @endif

            </div>

          </div>

        </div>

      </div>

      @endforeach

    </div>

  </div>

</section>

{{-- =========================================================
     3. FOTO KEGIATAN
========================================================= --}}
@if($fotoKegiatan->count() > 0)

<section
  class="py-24
           bg-[#F7F3EE]
           border-b
           border-[#E8DED4]">

  <div class="max-w-7xl mx-auto px-6">

    {{-- =================================================
             HEADER
        ================================================== --}}
    <div class="text-center mb-14">

      <span
        class="text-[10px]
                       uppercase
                       font-bold
                       tracking-[0.3em]
                       text-[#A67844]">

        DOKUMENTASI TIM

      </span>

      <h2
        class="text-3xl
                       md:text-4xl
                       font-black
                       text-[#3C2922]
                       mt-2
                       uppercase
                       tracking-wide">

        Foto Kegiatan

      </h2>

      <div
        class="w-16
                       h-[2px]
                       bg-[#C8A165]
                       mx-auto
                       mt-4
                       mb-5">
      </div>

      <p
        class="max-w-2xl
                       mx-auto
                       text-sm
                       text-gray-600
                       leading-relaxed">

        Dokumentasi kegiatan dan momen kebersamaan
        tim SATTVA Architecture.

      </p>

    </div>


    {{-- =================================================
             GRID FOTO
        ================================================== --}}
    <div
      class="grid
                   grid-cols-1
                   sm:grid-cols-2
                   lg:grid-cols-4
                   gap-6">


      @foreach($fotoKegiatan as $foto)

      {{-- =================================================
                 CARD
            ================================================== --}}
      <div
        class="group
                       bg-white
                       overflow-hidden
                       border
                       border-[#E4D8CC]
                       shadow-sm
                       hover:shadow-xl
                       transition-all
                       duration-500
                       hover:-translate-y-1">


        {{-- =================================================
                     FOTO
                ================================================== --}}
        <div
          class="relative
                           w-full
                           h-56
                           overflow-hidden
                           bg-gray-100">


          @if($foto->foto)

          <img
            src="{{ asset('storage/' . $foto->foto) }}"
            alt="{{ $foto->judul }}"
            class="w-full
                                   h-full
                                   object-cover
                                   group-hover:scale-105
                                   transition-transform
                                   duration-700">

          @else

          <div
            class="w-full
                                   h-full
                                   flex
                                   items-center
                                   justify-center
                                   bg-[#EDE5DE]
                                   text-gray-400">

            <i class="fa-regular fa-image text-3xl"></i>

          </div>

          @endif


          {{-- OVERLAY --}}
          <div
            class="absolute
                               inset-0
                               bg-[#3C2922]/0
                               group-hover:bg-[#3C2922]/20
                               transition-all
                               duration-500">
          </div>


          {{-- GOLD LINE --}}
          <div
            class="absolute
                               bottom-0
                               left-0
                               right-0
                               h-1
                               bg-[#C8A165]">
          </div>

        </div>



        {{-- =================================================
                     INFORMASI FOTO
                ================================================== --}}
        <div
          class="bg-[#3C2922]
                           px-5
                           py-5
                           min-h-[115px]
                           flex
                           flex-col
                           justify-center">


          {{-- JUDUL --}}
          <h3
            class="text-sm
                               font-bold
                               text-white
                               leading-snug">

            {{ $foto->judul }}

          </h3>


          {{-- DESKRIPSI --}}
          @if($foto->deskripsi)

          <p
            class="text-xs
                                   text-[#E8DED4]
                                   mt-2
                                   leading-relaxed
                                   line-clamp-2">

            {{ $foto->deskripsi }}

          </p>

          @endif

        </div>

      </div>

      @endforeach

    </div>

  </div>

</section>

@endif


@endsection