<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>@yield('title', 'CV SATTVA')</title>

  {{-- TAILWIND --}}
  <script src="https://cdn.tailwindcss.com"></script>

  {{-- ALPINE JS --}}
  <script
    src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.10.2/cdn.min.js"
    defer>
  </script>

  {{-- USER CSS --}}
  <link
    rel="stylesheet"
    href="{{ asset('assets/css/user.css') }}">

  {{-- FONT AWESOME --}}
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  {{-- USER JS --}}
  <script src="{{ asset('assets/js/user.js') }}"></script>


  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');


    /* =========================================================
       RESET HALAMAN
    ========================================================= */

    html,
    body {
      margin: 0;
      padding: 0;
      width: 100%;
      min-height: 100%;
    }


    /* =========================================================
       BODY
       FLEX COLUMN AGAR FOOTER MENEMPEL KE BAWAH
    ========================================================= */

    body {
      min-height: 100vh;
      display: flex;
      flex-direction: column;

      font-family: 'Inter', sans-serif;
      background-color: #F7F3EE;
    }


    /* =========================================================
       MAIN
    ========================================================= */

    main {
      flex: 1 0 auto;
      width: 100%;
    }


    /* =========================================================
       FOOTER
    ========================================================= */

    footer {
      flex-shrink: 0;
      width: 100%;
    }


    /* =========================================================
       STRICT ARCHITECTURAL 90-DEGREE LINEAR RULE
    ========================================================= */

    * {
      border-radius: 0px !important;
    }


    /* =========================================================
       HERO
    ========================================================= */

    .hero-bg {
      background-size: cover;
      background-position: center;
      position: relative;
    }


    /* =========================================================
       TEXT SHADOW
    ========================================================= */

    .text-shadow-custom {
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
    }
  </style>

</head>


<body class="antialiased">


  {{-- =========================================================
       HEADER
  ========================================================== --}}

  <header
    class="fixed top-0 left-0 right-0 z-50
           bg-[#38251F] bg-opacity-95
           backdrop-blur-sm
           border-b border-[#C8A165]/20
           shadow-none">

    <div
      class="max-w-7xl mx-auto
             px-4 sm:px-6 lg:px-8
             py-4
             flex items-center justify-between">


      {{-- =====================================================
           LOGO
      ====================================================== --}}

      <a
        href="/"
        class="flex items-center gap-3">

        <img
          src="{{ asset('assets/img/cvsattvaicons.png') }}"
          alt="Logo CV Sattva"
          class="h-10 w-10 object-contain">

        <span
          class="text-2xl
                 font-extrabold
                 text-[#F7F3EE]
                 tracking-wider
                 uppercase">

          CV SATTVA

        </span>

      </a>


      {{-- =====================================================
           NAVBAR
      ====================================================== --}}

      <nav
        class="hidden md:flex space-x-6 items-center"
        x-data="{ open: false }">


        {{-- BERANDA --}}

        <a
          href="{{ url('/') }}"
          class="text-[#F7F3EE]
                 hover:text-[#C8A165]
                 font-medium
                 transition duration-200">

          BERANDA

        </a>


        {{-- =================================================
             TENTANG
        ================================================== --}}

        <div
          class="relative"
          x-data="{ open: false }">

          <button
            @click="open = !open"
            class="text-[#F7F3EE]
                   hover:text-[#C8A165]
                   font-medium
                   flex items-center
                   transition duration-200">

            TENTANG

            <svg
              class="ml-1 w-4 h-4 transition-transform duration-200"
              :class="{ 'rotate-180': open }"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24">

              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M19 9l-7 7-7-7" />

            </svg>

          </button>


          {{-- DROPDOWN --}}

          <div
            x-show="open"
            @click.away="open = false"
            x-transition
            class="absolute left-0 mt-2 w-40
                   bg-white
                   border border-[#C8A165]/35
                   shadow-none
                   z-50">


            <a
              href="{{ url('/tentang/perusahaan') }}"
              class="block px-4 py-2
                     text-gray-700
                     hover:bg-[#F7F3EE]
                     hover:text-[#6B4423]
                     transition
                     font-medium
                     text-xs">

              Perusahaan

            </a>


            <a
              href="{{ url('/tentang/tim') }}"
              class="block px-4 py-2
                     text-gray-700
                     hover:bg-[#F7F3EE]
                     hover:text-[#6B4423]
                     transition
                     font-medium
                     text-xs">

              Tim Kami

            </a>


            <a
              href="{{ url('/tentang/penghargaan') }}"
              class="block px-4 py-2
                     text-gray-700
                     hover:bg-[#F7F3EE]
                     hover:text-[#6B4423]
                     transition
                     font-medium
                     text-xs">

              Penghargaan

            </a>

          </div>

        </div>


        {{-- PROYEK --}}

        <a
          href="{{ route('user.proyek') }}"
          class="text-[#F7F3EE]
                 hover:text-[#C8A165]
                 font-medium
                 transition duration-200">

          PROYEK

        </a>


        {{-- KONTAK --}}

        <a
          href="{{ url('/kontak') }}"
          class="text-[#F7F3EE]
                 hover:text-[#C8A165]
                 font-medium
                 transition duration-200">

          KONTAK

        </a>

      </nav>

    </div>

  </header>



  {{-- =========================================================
       MAIN CONTENT
       flex-1 = mengambil sisa tinggi halaman
  ========================================================== --}}

  <main class="flex-1 w-full">

    @yield('content')

  </main>



  {{-- =========================================================
       FOOTER
  ========================================================== --}}

  <footer
    id="kontak"
    class="bg-[#38251F] text-white py-14">


    <div
      class="max-w-7xl mx-auto
             px-6 lg:px-8">


      @php

      // Mengambil data kontak dari database
      $footerKontak = DB::table('kontak')->first();

      @endphp


      {{-- =====================================================
           INFORMASI FOOTER
      ====================================================== --}}

      <div
        class="grid
               grid-cols-1
               sm:grid-cols-2
               lg:grid-cols-4
               gap-10
               lg:gap-8">


        {{-- =================================================
             KOLOM 1
             PROFIL CV SATTVA
        ================================================== --}}

        <div class="text-left">

          <h3
            class="text-3xl
                   font-extrabold
                   text-[#C8A165]
                   mb-4">

            CV SATTVA

          </h3>


          <p
            class="text-gray-300
                   text-sm
                   leading-relaxed
                   max-w-xs">

            Merancang ruang yang memadukan
            keindahan, fungsi, dan makna.

          </p>

        </div>



        {{-- =================================================
             KOLOM 2
             HUBUNGI KAMI
        ================================================== --}}

        <div>

          <h4
            class="text-xl
                   font-bold
                   text-white
                   mb-4
                   border-b
                   border-[#C8A165]
                   pb-3">

            Hubungi Kami

          </h4>


          @if($footerKontak)


          {{-- NOMOR TELEPON --}}

          <div class="mb-4">

            <p
              class="text-sm
                     text-gray-400
                     mb-1">

              No Telepon

            </p>


            <a
              href="https://wa.me/{{ $footerKontak->linkwa ?? preg_replace('/[^0-9]/', '', $footerKontak->notelepon) }}"
              target="_blank"
              class="text-gray-200
                     hover:text-[#C8A165]
                     transition-colors">

              {{ $footerKontak->notelepon }}

            </a>

          </div>



          {{-- EMAIL --}}

          <div>

            <p
              class="text-sm
                     text-gray-400
                     mb-1">

              Email

            </p>


            <a
              href="mailto:{{ $footerKontak->email }}"
              class="text-gray-200
                     hover:text-[#C8A165]
                     transition-colors
                     break-words">

              {{ $footerKontak->email }}

            </a>

          </div>


          @else


          {{-- FALLBACK NOMOR --}}

          <div class="mb-4">

            <p
              class="text-sm
                     text-gray-400
                     mb-1">

              No Telepon

            </p>


            <p class="text-gray-200">

              085723108497

            </p>

          </div>


          {{-- FALLBACK EMAIL --}}

          <div>

            <p
              class="text-sm
                     text-gray-400
                     mb-1">

              Email

            </p>


            <p class="text-gray-200">

              cvsattva@gmail.com

            </p>

          </div>


          @endif

        </div>



        {{-- =================================================
             KOLOM 3
             ALAMAT
        ================================================== --}}

        <div>

          <h4
            class="text-xl
                   font-bold
                   text-white
                   mb-4
                   border-b
                   border-[#C8A165]
                   pb-3">

            Alamat

          </h4>


          @if($footerKontak)


          <p
            class="text-sm
                   text-gray-400
                   mb-1">

            Kantor

          </p>


          <p
            class="text-gray-200
                   leading-relaxed">

            {{ $footerKontak->kantor }}

          </p>


          @else


          <p
            class="text-sm
                   text-gray-400
                   mb-1">

            Kantor

          </p>


          <p
            class="text-gray-200
                   leading-relaxed">

            Sukabumi, Jawa Barat

          </p>


          @endif

        </div>



        {{-- =================================================
             KOLOM 4
             JAM KERJA
        ================================================== --}}

        <div>

          <h4
            class="text-xl
                   font-bold
                   text-white
                   mb-4
                   border-b
                   border-[#C8A165]
                   pb-3">

            Jam Kerja

          </h4>


          <div class="space-y-3">


            {{-- SENIN - JUMAT --}}

            <div>

              <p
                class="text-sm
                       text-gray-400
                       mb-1">

                Senin - Jumat

              </p>


              <p class="text-gray-200">

                08:00 - 17:00 WIB

              </p>

            </div>


            {{-- SABTU - MINGGU --}}

            <div>

              <p
                class="text-sm
                       text-gray-400
                       mb-1">

                Sabtu - Minggu

              </p>


              <p class="text-gray-200">

                Libur

              </p>

            </div>

          </div>

        </div>

      </div>



      {{-- =====================================================
           GARIS PEMISAH + COPYRIGHT
      ====================================================== --}}

      <div
        class="mt-12
               pt-7
               border-t
               border-[#5C3921]">


        <p
          class="text-sm
                 text-gray-400
                 text-center">

          &copy; {{ date('Y') }}
          CV Sattva.
          Seluruh Hak Cipta Dilindungi.

        </p>

      </div>

    </div>

  </footer>


</body>

</html>