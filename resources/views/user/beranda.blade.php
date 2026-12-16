@extends('layouts.user')

@section('title', 'Beranda - SATTVA Architecture')

@section('content')

<!-- HERO -->
<section
  class="relative w-full h-screen overflow-hidden bg-black"
  x-data="{
        activeSlide: 0,

        slides: [
            @if(isset($proyek_pilihan) && $proyek_pilihan->isNotEmpty())

                @foreach($proyek_pilihan as $index => $proyek)

                {
                    image: '{{ $proyek->gambarproyek
                        ? asset('storage/' . $proyek->gambarproyek)
                        : 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80'
                    }}',

                    title: '{{ (isset($beranda) && $beranda->slogan_utama)
                        ? $beranda->slogan_utama
                        : 'MEMBANGUN HARMONI'
                    }}',

                    subtitle: '{{ (isset($beranda) && $beranda->sub_slogan)
                        ? $beranda->sub_slogan
                        : 'Mengintegrasikan presisi struktural dengan konteks sekitar untuk menciptakan tempat perlindungan yang abadi.'
                    }}',

                    tag: 'PROYEK {{ $index + 1 }} / {{ strtoupper($proyek->namaproyek) }}'
                },

                @endforeach

            @else

                {
                    image: '{{ (isset($beranda) && $beranda->gambar_hero)
                        ? asset('storage/' . $beranda->gambar_hero)
                        : 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80'
                    }}',

                    title: '{{ (isset($beranda) && $beranda->slogan_utama)
                        ? $beranda->slogan_utama
                        : 'MEMBANGUN HARMONI'
                    }}',

                    subtitle: '{{ (isset($beranda) && $beranda->sub_slogan)
                        ? $beranda->sub_slogan
                        : 'Mengintegrasikan presisi struktural dengan konteks sekitar untuk menciptakan tempat perlindungan yang abadi.'
                    }}',

                    tag: 'PORTOFOLIO MEGA PROYEK SATTVA'
                }

            @endif
        ],

        next() {
            this.activeSlide =
                (this.activeSlide + 1) % this.slides.length
        },

        init() {
            setInterval(() => this.next(), 5000)
        }
    }">

  {{-- =========================================================
        BACKGROUND SLIDER
    ========================================================== --}}

  <template
    x-for="(slide, index) in slides"
    :key="index">

    <div
      class="absolute inset-0 bg-cover bg-center transition-all duration-1000 ease-in-out"
      :style="'background-image: url(' + slide.image + ')'"
      x-show="activeSlide === index"

      x-transition:enter="transition-opacity duration-1000"
      x-transition:enter-start="opacity-0"
      x-transition:enter-end="opacity-100"

      x-transition:leave="transition-opacity duration-1000"
      x-transition:leave-start="opacity-100"
      x-transition:leave-end="opacity-0">
    </div>

  </template>


  {{-- =========================================================
        OVERLAY GELAP
    ========================================================== --}}

  <div class="absolute inset-0 bg-black/40 z-10"></div>


  {{-- =========================================================
      CONTENT HERO
========================================================= --}}

  <div
    class="absolute inset-0 z-20 flex items-start justify-center
         px-6 md:px-16 pt-24 md:pt-28 lg:pt-28">

    <div
      class="w-full max-w-7xl grid grid-cols-1 lg:grid-cols-12
           gap-8 items-start">


      {{-- =================================================
             TEXT HERO
        ================================================== --}}

      <div class="lg:col-span-7 text-left relative">

        {{-- TAG --}}
        <span
          class="text-[10px] tracking-[0.3em] font-bold 
                     text-[#C8A165] block mb-4 uppercase"
          x-text="slides[activeSlide].tag">
        </span>


        {{-- TITLE --}}
        <h1
          class="text-4xl md:text-5xl lg:text-6xl xl:text-7xl
         font-black text-[#F7F3EE]
         mb-4 leading-[0.95] tracking-wide
         uppercase drop-shadow-2xl">

          MENCIPTAKAN
          <br>

          <span
            class="text-[#C8A165]"
            x-text="slides[activeSlide].title">
            KARYA TERBAIK
          </span>

        </h1>


        {{-- SUBTITLE --}}
        <p
          class="text-xs md:text-sm text-gray-200 mb-6
         font-light max-w-lg leading-relaxed
         text-justify drop-shadow-lg"
          x-text="slides[activeSlide].subtitle">
        </p>


        {{-- BUTTON --}}
        <div class="flex">

          <a
            href="#about"
            class="px-8 py-3
         bg-[#C8A165]
         hover:bg-[#3C2922]
         text-[#3C2922]
         hover:text-[#F7F3EE]
         font-bold text-xs
         tracking-widest uppercase
         transition-all duration-300
         border border-[#C8A165]
         rounded-md">

            JELAJAHI LEBIH LANJUT

          </a>

        </div>

      </div>


      {{-- =================================================
             DECORATION / IMAGE KANAN
        ================================================== --}}

      <div
        class="lg:col-span-5 relative hidden lg:flex 
                 justify-end items-center h-[450px]">

        {{-- GRID DEKORASI --}}
        <div
          class="absolute inset-0 opacity-20 pointer-events-none">

          <svg
            class="w-full h-full text-[#C8A165]"
            fill="none"
            viewBox="0 0 400 400">

            <line
              x1="0"
              y1="100"
              x2="400"
              y2="100"
              stroke="currentColor"
              stroke-width="1" />

            <line
              x1="100"
              y1="0"
              x2="100"
              y2="400"
              stroke="currentColor"
              stroke-width="1" />

            <circle
              cx="100"
              cy="100"
              r="80"
              stroke="currentColor"
              stroke-width="1"
              stroke-dasharray="4" />

          </svg>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- =========================================================
     TENTANG PERUSAHAAN
========================================================= -->
<section id="about" class="bg-white py-20">

  <!-- HEADER SECTION -->
  <div class="max-w-5xl mx-auto px-6 text-center mb-14">

    <span class="text-xs md:text-sm uppercase font-bold tracking-[0.3em] text-[#B08A57]">
      {{ (isset($beranda) && $beranda->tentang_subjudul)
                ? $beranda->tentang_subjudul
                : 'ARSITEKTUR & KONSTRUKSI BERKUALITAS' }}
    </span>

    <h2 class="mt-3 text-3xl md:text-5xl font-black text-[#3C2922] uppercase tracking-tight">
      {{ (isset($beranda) && $beranda->tentang_judul)
                ? $beranda->tentang_judul
                : 'MENGAPA MEMILIH KAMI' }}
    </h2>

    <!-- GARIS SERAGAM -->
    <div class="section-line"></div>

    <p class="mt-5 text-gray-600 text-sm md:text-base max-w-3xl mx-auto">
      {{ (isset($beranda) && $beranda->tentang_deskripsi_1)
                ? $beranda->tentang_deskripsi_1
                : 'Kami menghadirkan solusi arsitektur dan konstruksi yang mengutamakan kualitas, pengalaman, ketepatan dan kepuasan klien.' }}
    </p>

  </div>


  <!-- CONTENT UTAMA -->
  <div class="max-w-7xl mx-auto px-6">

    <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[550px] overflow-hidden shadow-2xl">

      <!-- GAMBAR -->
      <div class="relative min-h-[400px] lg:min-h-full overflow-hidden">

        <img
          src="{{ (isset($sloganperusahaan) && $sloganperusahaan->gambar)
                        ? asset('storage/' . $sloganperusahaan->gambar)
                        : asset('images/construction.jpg') }}"
          alt="Proyek konstruksi"
          class="absolute inset-0 w-full h-full object-cover">

        <div class="absolute inset-0 bg-black/10"></div>

        <!-- LABEL SLOGAN -->
        <div class="absolute bottom-8 left-8 bg-[#F7F2EA]/95 px-6 py-4 shadow-xl">

          <span class="text-xs uppercase tracking-[0.2em] font-bold text-[#B08A57]">
            {{ (isset($sloganperusahaan) && $sloganperusahaan->slogan)
                            ? $sloganperusahaan->slogan
                            : 'QUALITY CONSTRUCTION' }}
          </span>

          <p class="text-[#3C2922] font-bold mt-1">
            {{ (isset($sloganperusahaan) && $sloganperusahaan->sub_slogan)
                            ? $sloganperusahaan->sub_slogan
                            : 'Membangun dengan kualitas dan integritas' }}
          </p>

        </div>

      </div>


      <!-- INFORMASI PERUSAHAAN -->
      <div class="bg-[#3C2922] px-8 md:px-12 lg:px-14 py-12 md:py-14 flex items-center">

        <div class="w-full space-y-9">

          @if(isset($informasiperusahaan) && $informasiperusahaan->count())

          @foreach($informasiperusahaan->take(4) as $index => $info)

          <div class="flex gap-5">

            <div class="flex-shrink-0 w-12 h-12 border border-[#C8A165] flex items-center justify-center">

              <span class="text-[#C8A165] text-xl">
                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
              </span>

            </div>

            <div>

              <h3 class="text-xl md:text-2xl font-bold text-[#C8A165]">
                {{ $info->judul }}
              </h3>

              <p class="text-[#E9E0D5] text-sm leading-relaxed mt-2">
                {{ $info->deskripsi }}
              </p>

            </div>

          </div>

          @endforeach

          @else

          <div class="text-center py-10">

            <p class="text-[#E9E0D5] text-sm">
              Informasi perusahaan belum tersedia.
            </p>

          </div>

          @endif

        </div>

      </div>

    </div>

  </div>


  <!-- STATISTIK PERUSAHAAN -->
  <div class="w-full px-1 mt-16">

    <div
      class="w-full border border-[#C8A165]/40 shadow-xl bg-cover bg-center relative overflow-hidden"
      style="background-image: url('{{ asset('assets/img/statistik.jpg') }}');">

      <div class="absolute inset-0 bg-[#3C2922]/70"></div>

      <div class="relative z-10 grid grid-cols-2 lg:grid-cols-4">

        @if(isset($statistik) && $statistik->count())

        @foreach($statistik->take(4) as $index => $stat)

        <div
          class="p-7 md:p-9 text-center
                            {{ $index < 2 ? 'border-b lg:border-b-0' : '' }}
                            {{ $index < 3 ? 'lg:border-r' : '' }}
                            border-[#C8A165]/30">

          <span class="block text-4xl md:text-5xl font-black text-[#C8A165]">
            {{ $stat->nilai }}
          </span>

          <span class="block mt-3 text-xs font-bold uppercase tracking-[0.15em] text-[#E9E0D5]">
            {{ $stat->nama }}
          </span>

        </div>

        @endforeach

        @else

        <div class="col-span-2 lg:col-span-4 p-10 text-center">

          <span class="text-[#E9E0D5] text-sm">
            Statistik perusahaan belum tersedia.
          </span>

        </div>

        @endif

      </div>

    </div>

  </div>

</section>
<!-- END TENTANG -->

<!-- =========================================================
     LAYANAN
========================================================= -->
<section id="services" class="py-20 bg-[#FFFFFF]/40 relative">

  <div class="max-w-6xl mx-auto px-6 text-center">

    <!-- SUB JUDUL -->
    <span class="text-xs uppercase font-extrabold tracking-[0.25em] text-[#C8A165] block">
      LAYANAN KAMI
    </span>

    <!-- JUDUL -->
    <h2 class="text-3xl md:text-4xl font-black text-[#3C2922] mt-2 uppercase tracking-widest">
      APA YANG KAMI KUASAI
    </h2>

    <!-- GARIS SERAGAM -->
    <div class="section-line"></div>


    <!-- GRID LAYANAN -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mt-12">

      @if(isset($layanan) && $layanan->count())

      @foreach($layanan as $item)

      <div class="border border-gray-200 bg-[#F7F3EE] p-8 hover:border-[#C8A165] shadow-md hover:shadow-xl transition-all duration-300 relative text-left group rounded-lg">

        <div class="absolute -top-[1px] -left-[1px] w-3 h-3 border-t-2 border-l-2 border-[#C8A165] opacity-0 group-hover:opacity-100 transition duration-300 rounded-tl-md"></div>

        <div class="w-16 h-16 mb-5 flex items-center justify-center">

          @if($item->gambar)

          <img
            src="{{ asset('storage/' . $item->gambar) }}"
            alt="{{ $item->judul }}"
            class="w-full h-full object-contain group-hover:scale-110 transition duration-300">

          @else

          <div class="w-16 h-16 flex items-center justify-center border border-[#C8A165]">
            <i class="fa-solid fa-image text-2xl text-[#C8A165]"></i>
          </div>

          @endif

        </div>

        <h3 class="text-sm font-bold text-[#3C2922] uppercase tracking-wider mb-2">
          {{ $item->judul }}
        </h3>

        <p class="text-xs text-gray-500 leading-relaxed font-light text-justify">
          {{ $item->deskripsi }}
        </p>

      </div>

      @endforeach

      @else

      <div class="col-span-1 sm:col-span-2 lg:col-span-4 py-10">

        <p class="text-sm text-gray-500">
          Layanan belum tersedia.
        </p>

      </div>

      @endif

    </div>

  </div>

</section>

<!-- =========================================================
     JENIS PROYEK
========================================================= -->
<section id="jenis-proyek" class="py-20 bg-[#F7F3EE]">

  <div class="max-w-7xl mx-auto px-6">

    <!-- JUDUL -->
    <div class="text-center mb-12">

      <span class="text-xs uppercase font-extrabold tracking-[0.3em] text-[#C8A165] block">
        JENIS PROYEK
      </span>

      <h2 class="text-3xl md:text-4xl font-black text-[#3C2922] mt-2 uppercase tracking-tight">
        Proyek yang Kami Tangani
      </h2>

      <!-- GARIS SERAGAM -->
      <div class="section-line"></div>

    </div>


    <!-- GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 max-w-5xl mx-auto">

      <!-- RUMAH -->
      <div class="h-[160px] border border-[#C8A165]/50 bg-white flex flex-col items-center justify-center px-4 text-center hover:border-[#C8A165] hover:shadow-lg transition-all duration-300 group">

        <div class="text-4xl text-[#3C2922] mb-5 group-hover:text-[#C8A165] transition duration-300">
          <i class="fa-solid fa-house"></i>
        </div>

        <h3 class="text-base font-bold text-[#3C2922]">
          Rumah
        </h3>

      </div>


      <!-- KAFE -->
      <div class="h-[160px] border border-[#C8A165]/50 bg-white flex flex-col items-center justify-center px-4 text-center hover:border-[#C8A165] hover:shadow-lg transition-all duration-300 group">

        <div class="text-4xl text-[#3C2922] mb-5 group-hover:text-[#C8A165] transition duration-300">
          <i class="fa-solid fa-mug-hot"></i>
        </div>

        <h3 class="text-base font-bold text-[#3C2922]">
          Kafe
        </h3>

      </div>


      <!-- KANTOR -->
      <div class="h-[160px] border border-[#C8A165]/50 bg-white flex flex-col items-center justify-center px-4 text-center hover:border-[#C8A165] hover:shadow-lg transition-all duration-300 group">

        <div class="text-4xl text-[#3C2922] mb-5 group-hover:text-[#C8A165] transition duration-300">
          <i class="fa-solid fa-building"></i>
        </div>

        <h3 class="text-base font-bold text-[#3C2922]">
          Kantor
        </h3>

      </div>


      <!-- TAMAN -->
      <div class="h-[160px] border border-[#C8A165]/50 bg-white flex flex-col items-center justify-center px-4 text-center hover:border-[#C8A165] hover:shadow-lg transition-all duration-300 group">

        <div class="text-4xl text-[#3C2922] mb-5 group-hover:text-[#C8A165] transition duration-300">
          <i class="fa-solid fa-tree"></i>
        </div>

        <h3 class="text-base font-bold text-[#3C2922]">
          Taman
        </h3>

      </div>


      <!-- INTERIOR -->
      <div class="h-[160px] border border-[#C8A165]/50 bg-white flex flex-col items-center justify-center px-4 text-center hover:border-[#C8A165] hover:shadow-lg transition-all duration-300 group">

        <div class="text-4xl text-[#3C2922] mb-5 group-hover:text-[#C8A165] transition duration-300">
          <i class="fa-solid fa-couch"></i>
        </div>

        <h3 class="text-base font-bold text-[#3C2922]">
          Interior
        </h3>

      </div>


      <!-- LAINNYA -->
      <div class="h-[160px] border border-[#C8A165]/50 bg-white flex flex-col items-center justify-center px-4 text-center hover:border-[#C8A165] hover:shadow-lg transition-all duration-300 group">

        <div class="text-4xl text-[#3C2922] mb-5 group-hover:text-[#C8A165] transition duration-300">
          <i class="fa-solid fa-layer-group"></i>
        </div>

        <h3 class="text-base font-bold text-[#3C2922]">
          Lainnya
        </h3>

      </div>

    </div>

  </div>

</section>

<!-- =========================================================
     PORTOFOLIO PROYEK
========================================================= -->
<section id="proyek" class="py-24 bg-white border-t border-b border-[#EFE9E4] relative">

  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-16">

      <span class="text-xs uppercase font-extrabold tracking-[0.3em] text-[#C8A165] block">
        PROYEK KAMI
      </span>

      <h2 class="text-3xl md:text-4xl font-black text-[#3C2922] mt-2 tracking-tight uppercase">
        Karya Pilihan Kami
      </h2>

      <!-- GARIS SERAGAM -->
      <div class="section-line"></div>

    </div>


    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

      @forelse($proyek_pilihan as $proyek)

      <a
        href="{{ route('user.proyek.proyek_detail', $proyek->proyek_id) }}"
        class="group block relative bg-white border border-gray-200 p-3 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 rounded-lg overflow-hidden">

        <div class="absolute inset-0 border border-[#C8A165] opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none m-1.5 rounded-lg"></div>

        <div class="aspect-[4/3] w-full overflow-hidden bg-gray-100 relative border border-gray-300 rounded-md">

          <img
            src="{{ asset('storage/' . $proyek->gambarproyek) }}"
            class="w-full h-full object-cover group-hover:scale-105 transition duration-700 rounded-md"
            alt="{{ $proyek->namaproyek }}">

        </div>

        <div class="p-6 bg-[#3C2922] text-[#F7F3EE] mt-3 border-t-2 border-[#C8A165] rounded-b-md">

          <span class="text-[9px] font-bold text-[#C8A165] tracking-[0.2em] uppercase block mb-1.5">
            {{ $proyek->kategoriproyek }}
          </span>

          <h3 class="text-sm font-bold text-white group-hover:text-[#C8A165] transition duration-300 truncate uppercase tracking-wider">
            {{ $proyek->namaproyek }}
          </h3>

          <p class="text-[11px] text-gray-300 mt-2 line-clamp-2 leading-relaxed text-justify font-light">
            {{ $proyek->deskripsi }}
          </p>

        </div>

      </a>

      @empty

      <div class="col-span-3 text-center text-gray-400 py-12 text-sm italic border border-dashed border-gray-300 rounded-lg">
        Belum ada karya pilihan yang ditambahkan.
      </div>

      @endforelse

    </div>


    <div class="text-center mt-16">

      <a
        href="{{ route('user.proyek') }}"
        class="inline-flex items-center justify-center px-10 py-3.5 border-2 border-[#3C2922] text-[#3C2922] hover:bg-[#C8A165] hover:border-[#C8A165] hover:text-[#3C2922] font-bold text-xs tracking-widest uppercase transition-all duration-300 rounded-md">

        Lihat Semua Proyek

        <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>

      </a>

    </div>

  </div>

</section>

<!-- =========================================================
     PROSES KERJA
========================================================= -->
<section id="proses-kerja" class="py-20 bg-white">

  <div class="max-w-7xl mx-auto px-6">

    <!-- JUDUL -->
    <div class="text-center mb-12">

      <span class="text-sm font-semibold tracking-[0.2em] text-[#C8A165] uppercase">
        Proses Kerja
      </span>

      <h2 class="text-3xl md:text-4xl font-bold text-[#4A2E14] mt-3">
        Bagaimana Kami Bekerja
      </h2>

      <!-- GARIS SERAGAM -->
      <div class="section-line"></div>

      <p class="text-gray-500 mt-4 max-w-2xl mx-auto">
        Setiap proyek kami kerjakan melalui tahapan yang terstruktur
        untuk memastikan proses berjalan dengan baik.
      </p>

    </div>


    @if(isset($proseskerja) && $proseskerja->count() > 0)

    <div class="pk-wrapper">

      @foreach($proseskerja as $index => $proses)

      @php
      preg_match('/\d+/', (string) $proses->nomor_step, $matches);

      $nomor = !empty($matches)
      ? (int) $matches[0]
      : $index + 1;
      @endphp

      <div class="pk-step">

        <div class="pk-number">

          <span class="pk-number-text">
            {{ str_pad($nomor, 2, '0', STR_PAD_LEFT) }}
          </span>

          <span class="pk-arrow">
            {{ $loop->last ? '✓' : '→' }}
          </span>

        </div>


        <div class="pk-content">

          <span class="pk-label">
            {{ $proses->nomor_step }}
          </span>

          <h3 class="pk-title">
            {{ $proses->judul }}
          </h3>

          <p class="pk-description">
            {{ $proses->deskripsi }}
          </p>

        </div>

      </div>

      @endforeach

    </div>

    @else

    <div class="text-center py-12">

      <p class="text-sm text-gray-500">
        Proses kerja belum tersedia.
      </p>

    </div>

    @endif

  </div>

</section>

{{-- FAQ --}}
<section id="faq" class="faq-section">
  <div class="faq-container">

    {{-- JUDUL FAQ --}}
    <div class="faq-heading">
      <span class="faq-subtitle">
        TANYA JAWAB UMUM
      </span>

      <h2>
        Pertanyaan yang Sering Diajukan
      </h2>
      <div class="section-line"></div>
    </div>

    {{-- ISI FAQ --}}
    @if(isset($faqs) && $faqs->count() > 0)

    <div class="faq-content">
      {{-- =========================
                     BAGIAN KIRI - FAQ
                ========================== --}}
      <div
        class="faq-list"
        x-data="{ activeFaq: null }">

        @foreach($faqs as $index => $faq)

        <div class="faq-item">
          {{-- PERTANYAAN --}}
          <button
            type="button"
            class="faq-question"
            @click="
                                    activeFaq =
                                    activeFaq === {{ $index }}
                                    ? null
                                    : {{ $index }}
                                ">

            <span>
              {{ $faq->pertanyaan }}
            </span>
            <i
              class="fa-solid fa-chevron-down faq-icon"
              :class="{
                                        'faq-icon-active':
                                        activeFaq === {{ $index }}
                                    }"></i>
          </button>

          {{-- JAWABAN --}}
          <div
            class="faq-answer-wrapper"
            x-ref="container{{ $index }}"
            :style="
                                    activeFaq === {{ $index }}
                                        ? 'max-height: ' +
                                          $refs.container{{ $index }}.scrollHeight +
                                          'px; opacity: 1;'
                                        : 'max-height: 0px; opacity: 0;'
                                ">
            <div class="faq-answer">
              {{ $faq->jawaban }}
            </div>
          </div>
        </div>
        @endforeach
      </div>

      {{-- BAGIAN KANAN - FOTO  --}}
      <div class="faq-image-wrapper">
        <div class="faq-image-frame">

          <img
            src="{{ asset('assets/img/faq.jpg') }}"
            alt="CV Sattva Abqary Contract"
            class="faq-image">
        </div>
      </div>
    </div>

    @else

    <div class="faq-empty">
      Belum ada FAQ yang ditambahkan di database.
      Silakan isi melalui dashboard admin.
    </div>
    @endif
  </div>
</section>

{{--=TESTIMONI = --}}

<section id="testimoni" class="testimonial-section">
  <!-- JUDUL -->
  <div class="text-center mb-12">

    <span
      class="text-sm uppercase tracking-[0.25em]"
      style="color:#C8A165;">
      Testimoni
    </span>

    <h2
      class="text-3xl md:text-4xl font-bold mt-3"
      style="color:#3C2922;">
      Apa Kata Mereka
    </h2>

    <!-- GARIS SERAGAM -->
    <div class="section-line"></div>

    <p class="mt-4 text-gray-500">
      Pengalaman mereka bersama CV Sattva Abqary Contract
    </p>

  </div>


  {{-- CAROUSEL --}}
  <div
    class="testimonial-carousel"
    x-data="testimonialCarousel({{ $testimoni->count() }})"
    x-init="init()"
    x-cloak>
    <div
      class="testimonial-viewport"
      x-ref="viewport">
      <div
        class="testimonial-slider"
        x-ref="track"
        :style="`
                        --testimonial-slide-width: ${slideWidth}px;
                        transform: translate3d(-${currentIndex * slideWidth}px, 0, 0);
                    `">

        {{-- CLONE BAGIAN AWAL --}}
        @if($testimoni->count() > 3)
        @foreach($testimoni->slice($testimoni->count() - 3, 3) as $item)

        <div class="testimonial-slide">
          <div class="testimonial-card">
            <img
              src="{{ asset('storage/' . ltrim($item->gambar, '/')) }}"
              alt="Testimoni">
          </div>
        </div>
        @endforeach
        @endif

        {{-- DATA ASLI --}}
        @foreach($testimoni as $item)

        <div class="testimonial-slide">
          <div class="testimonial-card">
            <img
              src="{{ asset('storage/' . ltrim($item->gambar, '/')) }}"
              alt="Testimoni">
          </div>
        </div>
        @endforeach

        {{-- CLONE BAGIAN AKHIR --}}
        @if($testimoni->count() > 3)
        @foreach($testimoni->take(3) as $item)

        <div class="testimonial-slide">
          <div class="testimonial-card">
            <img
              src="{{ asset('storage/' . ltrim($item->gambar, '/')) }}"
              alt="Testimoni">
          </div>
        </div>
        @endforeach
        @endif
      </div>
    </div>

    {{-- NAVIGASI --}}
    @if($testimoni->count() > 3)

    <div class="testimonial-navigation">
      <button
        type="button"
        class="testimonial-nav-btn"
        @click="prev()">
        ←
      </button>

      <span
        class="text-sm"
        style="color:#4A2E14;"
        x-text="`${displayIndex} / {{ $testimoni->count() }}`"></span>

      <button
        type="button"
        class="testimonial-nav-btn"
        @click="next()">
        →
      </button>

    </div>
    @endif
  </div>
  </div>
</section>

{{-- =========================================================
     CLIENT KAMI
========================================================= --}}
<section id="client-kami" class="py-20 bg-white">

  <div class="max-w-7xl mx-auto px-6">

    <!-- JUDUL -->
    <div class="text-center">

      <h2 class="text-4xl md:text-5xl font-bold tracking-tight text-[#1F2937]">
        CLIENT KAMI
      </h2>

      <p class="mt-3 text-lg text-[#4A2E14]">
        Beberapa perusahaan dan instansi yang sudah mempercayakan
        pengerjaan konstruksinya dengan kami
      </p>

      <!-- GARIS SERAGAM -->
      <div class="section-line"></div>

    </div>


    {{-- LOGO CLIENT --}}
    <div class="mt-10">

      @if($klien->count() > 0)

      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5
                            items-center justify-items-center gap-x-8 gap-y-10">

        @foreach($klien as $item)

        <div class="w-full h-28 flex items-center justify-center">

          <img
            src="{{ asset('storage/' . ltrim($item->logo, '/')) }}"
            alt="{{ $item->nama }}"
            class="max-w-[150px] max-h-[80px] w-auto h-auto object-contain transition duration-300 hover:scale-105">

        </div>

        @endforeach

      </div>

      @else

      <div class="text-center text-gray-400 py-10">
        Belum ada data client.
      </div>
      @endif
    </div>
  </div>
</section>

<style>
  /* =========================================================
       GARIS JUDUL SEMUA SECTION
    ========================================================= */
  .section-line {
    width: 64px;
    height: 3px;
    background: #C8A165;
    margin: 16px auto 0;
  }
</style>

<style>
  /* =========================================================
  FAQ SECTION
  ========================================================= */

  .faq-section {
    width: 100%;
    padding: 90px 0;
    background: #ffffff;
    border-bottom: 1px solid #e5e7eb;
  }


  /* =========================================================
  CONTAINER
  ========================================================= */

  .faq-container {
    width: 100%;
    max-width: 1350px;
    margin: 0 auto;
    padding: 0 40px;
    box-sizing: border-box;
  }


  /* =========================================================
  JUDUL
  ========================================================= */

  .faq-heading {
    text-align: center;
    margin-bottom: 55px;
  }

  .faq-subtitle {
    display: block;

    font-size: 12px;
    font-weight: 800;

    letter-spacing: 0.25em;

    color: #c8a165;
  }

  .faq-heading h2 {
    margin-top: 8px;

    font-size: 38px;
    line-height: 1.2;

    font-weight: 900;

    color: #3c2922;

    text-transform: uppercase;

    letter-spacing: 0.08em;
  }

  .faq-line {
    width: 64px;
    height: 3px;
    margin: 16px auto 0;
    background: #C8A165;
  }


  /* =========================================================
  LAYOUT
  ========================================================= */

  .faq-content {
    display: grid;

    grid-template-columns:
      minmax(0, 1.15fr) minmax(380px, 0.85fr);

    gap: 55px;

    align-items: center;
  }


  /* =========================================================
  FAQ LIST
  ========================================================= */

  .faq-list {
    width: 100%;
  }

  .faq-item {
    width: 100%;

    margin-bottom: 14px;

    border-radius: 8px;

    overflow: hidden;

    border: 1px solid rgba(200, 161, 101, 0.35);

    background: #38251f;

    transition:
      border-color 0.3s ease,
      box-shadow 0.3s ease;
  }

  .faq-item:hover {
    border-color: #c8a165;

    box-shadow:
      0 6px 18px rgba(60, 41, 34, 0.08);
  }


  /* =========================================================
  PERTANYAAN
  ========================================================= */

  .faq-question {
    width: 100%;

    min-height: 68px;

    padding: 20px 24px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    border: none;

    background: #38251f;

    color: #ffffff;

    text-align: left;

    cursor: pointer;

    font-family: inherit;

    font-size: 13px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: 0.06em;

    transition:
      background 0.25s ease;
  }

  .faq-question:hover {
    background: #463027;
  }

  .faq-question span {
    flex: 1;
  }


  /* =========================================================
  ICON
  ========================================================= */

  .faq-icon {
    flex-shrink: 0;

    color: #c8a165;

    font-size: 12px;

    transition:
      transform 0.3s ease;
  }

  .faq-icon-active {
    transform: rotate(180deg);
  }


  /* =========================================================
  JAWABAN
  ========================================================= */

  .faq-answer-wrapper {
    overflow: hidden;

    max-height: 0;

    opacity: 0;

    transition:
      max-height 0.35s ease,
      opacity 0.25s ease;
  }

  .faq-answer {
    padding: 22px 24px;

    background: #faf6f0;

    border-top: 1px solid rgba(200, 161, 101, 0.25);

    color: #5f6368;

    font-size: 14px;

    line-height: 1.8;

    font-weight: 400;

    text-align: justify;
  }


  /* =========================================================
  FOTO FAQ
  ========================================================= */

  .faq-image-wrapper {
    width: 100%;

    display: flex;

    justify-content: center;
  }


  /* Frame foto */

  .faq-image-frame {
    position: relative;

    width: 100%;

    max-width: 500px;

    height: 570px;

    padding: 10px;

    background: #4a2e14;

    box-sizing: border-box;

    overflow: visible;
  }


  /* Foto */

  .faq-image {
    display: block;

    width: 100%;

    height: 100%;

    object-fit: cover;

    object-position: center;

    background: #f7f3ee;
  }


  /* =========================================================
  AKSEN SUDUT EMAS
  ========================================================= */

  .faq-image-frame::before {
    content: "";

    position: absolute;

    top: -10px;
    left: -10px;

    width: 55px;
    height: 55px;

    border-top: 2px solid #c8a165;
    border-left: 2px solid #c8a165;

    z-index: 3;
  }

  .faq-image-frame::after {
    content: "";

    position: absolute;

    right: -10px;
    bottom: -10px;

    width: 55px;
    height: 55px;

    border-right: 2px solid #c8a165;
    border-bottom: 2px solid #c8a165;

    z-index: 3;
  }


  /* =========================================================
  EMPTY FAQ
  ========================================================= */

  .faq-empty {
    width: 100%;

    padding: 50px;

    text-align: center;

    background: #ffffff;

    border: 1px dashed #d1d5db;

    border-radius: 8px;

    color: #9ca3af;

    font-size: 14px;

    font-style: italic;
  }


  /* =========================================================
  TABLET
  ========================================================= */

  @media (max-width: 1000px) {

    .faq-container {
      padding: 0 25px;
    }

    .faq-content {
      grid-template-columns: 1fr;

      gap: 45px;
    }

    .faq-image-wrapper {
      order: 2;
    }

    .faq-image-frame {
      max-width: 600px;

      height: 450px;
    }

  }


  /* =========================================================
  MOBILE
  ========================================================= */

  @media (max-width: 640px) {

    .faq-section {
      padding: 70px 0;
    }

    .faq-container {
      padding: 0 18px;
    }

    .faq-heading {
      margin-bottom: 40px;
    }

    .faq-heading h2 {
      font-size: 25px;

      letter-spacing: 0.04em;
    }

    .faq-content {
      gap: 35px;
    }

    .faq-question {
      min-height: 62px;

      padding: 17px 18px;

      font-size: 11px;

      letter-spacing: 0.04em;
    }

    .faq-answer {
      padding: 18px;

      font-size: 13px;

      line-height: 1.7;
    }

    .faq-image-frame {
      height: 400px;

      padding: 8px;
    }

    .faq-image-frame::before,
    .faq-image-frame::after {
      width: 40px;
      height: 40px;
    }

  }
</style>

{{-- == SS PROSES KERJA == --}}
<style>
  .pk-wrapper {
    width: 100%;
    height: 320px;
    display: flex;
    overflow: hidden;
    background: #ffffff;
    border: 1px solid #C8A165;
    border-radius: 4px;
    box-shadow: 0 8px 25px rgba(60, 41, 34, 0.06);
  }

  /* ==PROSES KERJA - STEP== */
  .pk-step {
    position: relative;
    flex: 1 1 0%;
    min-width: 0;
    height: 100%;
    overflow: hidden;
    background: #ffffff;
    border-right: 1px solid #E5E7EB;
    cursor: pointer;
    isolation: isolate;
    transition:
      flex-grow 0.45s ease,
      background-color 0.3s ease,
      border-color 0.3s ease;
  }

  .pk-step:last-child {
    border-right: none;
  }

  /* ==P SAAT HOVER== */

  .pk-step:hover {
    flex-grow: 4;
    background: #4A2E14;
    border-right-color: rgba(200, 161, 101, 0.4);
  }

  /*  NOMOR STEP */

  .pk-number {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 2;
    pointer-events: none;
    transition:
      width 0.45s ease,
      justify-content 0.45s ease,
      align-items 0.45s ease;
  }

  .pk-number-text {
    display: block;
    color: #D8D2CC;
    font-size: 18px;
    line-height: 1;
    font-weight: 700;
    transition:
      color 0.3s ease,
      font-size 0.3s ease;
  }

  /* == PANAH == */
  .pk-arrow {
    width: 46px;
    height: 46px;
    margin-top: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #C8A165;
    color: #ffffff;
    font-size: 22px;
    line-height: 1;
    transition:
      transform 0.3s ease,
      margin 0.3s ease;
  }

  /* == OMOR SAAT HOVER ==*/
  .pk-step:hover .pk-number {
    width: 100px;
    justify-content: center;
    align-items: center;
  }

  .pk-step:hover .pk-number-text {
    color: #C8A165;
    font-size: 16px;
  }

  .pk-step:hover .pk-arrow {
    transform: translateX(4px);
  }

  /* == CONTENT == */
  .pk-content {
    position: absolute;
    top: 0;
    left: 100px;
    right: 25px;
    height: 100%;
    padding: 55px 20px 30px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    opacity: 0;
    visibility: hidden;
    transform: translateX(15px);
    overflow: hidden;
    z-index: 3;
    pointer-events: none;
    transition:
      opacity 0.2s ease,
      visibility 0.2s ease,
      transform 0.35s ease;
  }

  /* == CONTENT MUNCUL SAAT HOVE == */
  .pk-step:hover .pk-content {
    opacity: 1;
    visibility: visible;
    transform: translateX(0);
    pointer-events: auto;
    transition-delay: 0.12s;
  }

  /* == LABEL == */
  .pk-label {
    display: block;
    margin-bottom: 10px;
    color: #C8A165;
    font-size: 11px;
    line-height: 1.2;
    font-weight: 700;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    white-space: nowrap;
  }

  /* == JUDUL == */
  .pk-title {
    margin: 0 0 14px;
    color: #F7F3EE;
    font-size: 24px;
    line-height: 1.25;
    font-weight: 700;
    white-space: normal;
    word-break: normal;
  }

  /* == DESKRIPSI == */
  .pk-description {
    margin: 0;
    max-width: 420px;
    color: #E9E0D5;
    font-size: 13px;
    line-height: 1.7;
    font-weight: 400;
    white-space: normal;
  }

  /* ==  DATA KOSONG == */
  .pk-empty {
    width: 100%;
    padding: 60px 20px;
    text-align: center;
    background: #FAF8F5;
    border: 1px dashed #D8D0C8;
    border-radius: 4px;
  }

  .pk-empty i {
    display: block;
    margin-bottom: 12px;
    color: #C8A165;
    font-size: 32px;
  }

  .pk-empty p {
    margin: 0;
    color: #4A2E14;
    font-size: 14px;
    font-weight: 700;
  }

  .pk-empty span {
    display: block;
    margin-top: 6px;
    color: #999999;
    font-size: 12px;
  }

  /* == PROSES KERJA - DESKTOP BESAR == */
  @media (min-width: 1280px) {
    .pk-wrapper {
      height: 340px;
    }

    .pk-step:hover {
      flex-grow: 3.8;
    }

    .pk-content {
      left: 105px;
      right: 35px;
      padding-top: 60px;
    }

    .pk-title {
      font-size: 27px;
    }

    .pk-description {
      font-size: 14px;
    }
  }

  /* == PROSES KERJA - TABLET == */
  @media (min-width: 769px) and (max-width: 1024px) {
    .pk-wrapper {
      height: 300px;
    }

    .pk-step:hover {
      flex-grow: 3;
    }

    .pk-content {
      left: 80px;
      right: 15px;
      padding: 40px 12px 20px;
    }

    .pk-title {
      font-size: 20px;
    }

    .pk-description {
      font-size: 12px;
    }

    .pk-number-text {
      font-size: 16px;
    }

    .pk-arrow {
      width: 40px;
      height: 40px;
      font-size: 18px;
    }
  }

  /* == PROSES KERJA - MOBILE == */
  @media (max-width: 768px) {

    .pk-wrapper {
      height: auto;
      display: flex;
      flex-direction: column;
      overflow: visible;
      border-radius: 6px;
    }

    .pk-step {
      width: 100%;
      min-height: 95px;
      height: auto;
      flex: none;
      display: flex;
      flex-direction: row;
      overflow: hidden;
      border-right: none;
      border-bottom: 1px solid #E5E7EB;
      transition:
        background-color 0.3s ease,
        min-height 0.3s ease;
    }

    .pk-step:last-child {
      border-bottom: none;
    }

    .pk-step:hover {
      width: 100%;
      flex: none;
      background: #4A2E14;
    }

    .pk-number {
      position: relative;
      top: auto;
      left: auto;
      width: 78px;
      min-width: 78px;
      height: 95px;
      flex-shrink: 0;
      border-right: 1px solid #E5E7EB;
      justify-content: center;
      align-items: center;
    }

    .pk-step:hover .pk-number {
      width: 78px;
    }

    .pk-number-text {
      font-size: 15px;
    }

    .pk-step:hover .pk-number-text {
      font-size: 15px;
    }

    .pk-arrow {
      width: 35px;
      height: 35px;
      margin-top: 8px;
      font-size: 17px;
    }

    /* CONTENT */

    .pk-content {
      position: relative;
      top: auto;
      left: auto;
      right: auto;
      width: auto;
      height: auto;
      flex: 1;
      padding: 18px;
      display: block;
      opacity: 1;
      visibility: visible;
      transform: none;
      overflow: visible;
      pointer-events: auto;
    }

    .pk-step:hover .pk-content {
      opacity: 1;
      visibility: visible;
      transform: none;
    }

    .pk-label {
      margin-bottom: 6px;
      font-size: 9px;
    }

    .pk-title {
      margin-bottom: 7px;
      color: #4A2E14;
      font-size: 17px;
      line-height: 1.3;
    }

    .pk-description {
      color: #666666;
      font-size: 12px;
      line-height: 1.6;
    }

    .pk-step:hover .pk-title {
      color: #F7F3EE;
    }

    .pk-step:hover .pk-description {
      color: #E9E0D5;
    }
  }

  /* == PROSES KERJA - MOBILE KECIL == */

  @media (max-width: 480px) {
    .pk-number {
      width: 68px;
      min-width: 68px;
    }

    .pk-step:hover .pk-number {
      width: 68px;
    }

    .pk-content {
      padding: 16px 14px;
    }

    .pk-title {
      font-size: 16px;
    }

    .pk-description {
      font-size: 11px;
    }
  }
</style>

{{-- CSS TESTIMONI --}}
<style>
  /* =========================================================
   TESTIMONI SECTION
========================================================= */

  .testimonial-section {
    width: 100%;
    overflow: hidden;
    padding: 60px 0;
    background: #ffffff;
  }


  /* =========================================================
   CONTAINER
========================================================= */

  .testimonial-container {
    width: 100%;
    max-width: 1250px;
    margin: 0 auto;
    padding: 0 30px;
    box-sizing: border-box;
  }


  /* =========================================================
   AREA SLIDER
========================================================= */

  .testimonial-viewport {
    width: 930px;
    max-width: 100%;
    margin: 0 auto;
    overflow: hidden;
    position: relative;
  }


  /* =========================================================
   TRACK
========================================================= */

  .testimonial-slider {
    display: flex;
    width: max-content;
    will-change: transform;
  }


  /* =========================================================
   SLIDE
========================================================= */

  .testimonial-slide {
    flex: 0 0 310px;
    width: 310px;

    box-sizing: border-box;

    padding: 0 5px;

    display: flex;
    justify-content: center;
  }

  .testimonial-card {
    position: relative;

    width: 300px;
    height: 533px;

    max-width: 300px;
    max-height: 533px;

    flex: 0 0 300px;
    flex-shrink: 0;

    background: #4a2e14;

    padding: 8px;

    box-sizing: border-box;

    overflow: visible;

    border: 1px solid #4a2e14;

    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
  }


  /* =========================================================
   FOTO / SCREENSHOT
========================================================= */

  .testimonial-card img {
    display: block;

    width: 100%;
    height: 100%;

    object-fit: contain;

    object-position: center;

    background: #ffffff;

    border: 1px solid #6b4728;

    box-sizing: border-box;
  }


  /* =========================================================
   AKSEN SUDUT EMAS
========================================================= */

  /* SUDUT KIRI ATAS */

  .testimonial-card::before {
    content: "";

    position: absolute;

    top: -7px;
    left: -7px;

    width: 28px;
    height: 28px;

    border-top: 2px solid #c8a165;
    border-left: 2px solid #c8a165;

    z-index: 5;

    pointer-events: none;
  }


  /* SUDUT KANAN BAWAH */

  .testimonial-card::after {
    content: "";

    position: absolute;

    right: -7px;
    bottom: -7px;

    width: 28px;
    height: 28px;

    border-right: 2px solid #c8a165;
    border-bottom: 2px solid #c8a165;

    z-index: 5;

    pointer-events: none;
  }


  /* =========================================================
   NAVIGASI
========================================================= */

  .testimonial-navigation {
    display: flex;

    justify-content: center;
    align-items: center;

    gap: 16px;

    margin-top: 30px;
  }


  /* =========================================================
   TOMBOL NAVIGASI
========================================================= */

  .testimonial-nav-btn {
    width: 42px;
    height: 42px;

    border-radius: 50%;

    border: 1px solid #c8a165;

    background: #ffffff;

    color: #4a2e14;

    display: flex;

    align-items: center;
    justify-content: center;

    cursor: pointer;

    transition: all 0.25s ease;
  }


  .testimonial-nav-btn:hover {
    background: #4a2e14;
    color: #ffffff;
  }


  .testimonial-nav-btn:disabled {
    opacity: 0.4;
    cursor: not-allowed;
  }


  /* =========================================================
   TABLET
========================================================= */

  @media (max-width: 1000px) {

    .testimonial-section {
      padding: 55px 0;
    }


    .testimonial-container {
      padding: 0 20px;
    }


    .testimonial-slide {
      padding: 0 8px;
    }


    .testimonial-card {

      /* 280 x 498 */
      width: 280px;
      height: 498px;

      max-width: 280px;
      max-height: 498px;
    }

  }


  /* =========================================================
   MOBILE
========================================================= */

  @media (max-width: 768px) {

    .testimonial-section {
      padding: 50px 0;
    }


    .testimonial-container {
      padding: 0 18px;
    }


    .testimonial-slide {
      padding: 0;
    }


    .testimonial-card {

      /* 270 x 480 */
      width: 270px;
      height: 480px;

      max-width: 270px;
      max-height: 480px;

      padding: 7px;
    }


    /* Aksen kiri atas */

    .testimonial-card::before {

      top: -6px;
      left: -6px;

      width: 24px;
      height: 24px;
    }


    /* Aksen kanan bawah */

    .testimonial-card::after {

      right: -6px;
      bottom: -6px;

      width: 24px;
      height: 24px;
    }


    .testimonial-navigation {
      margin-top: 25px;
    }


    .testimonial-nav-btn {
      width: 40px;
      height: 40px;
    }

  }


  /* =========================================================
   MOBILE KECIL
========================================================= */

  @media (max-width: 480px) {

    .testimonial-section {
      padding: 45px 0;
    }


    .testimonial-container {
      padding: 0 12px;
    }


    .testimonial-slide {
      padding: 0;
    }


    .testimonial-card {

      /* 240 x 427
           tetap rasio 9 : 16 */

      width: 240px;
      height: 427px;

      max-width: 240px;
      max-height: 427px;

      padding: 6px;
    }


    .testimonial-card::before {

      top: -5px;
      left: -5px;

      width: 22px;
      height: 22px;
    }


    .testimonial-card::after {

      right: -5px;
      bottom: -5px;

      width: 22px;
      height: 22px;
    }


    .testimonial-navigation {

      gap: 12px;

      margin-top: 20px;
    }


    .testimonial-nav-btn {

      width: 38px;
      height: 38px;

      font-size: 14px;
    }

  }


  /* =========================================================
   EXTRA SMALL
========================================================= */

  @media (max-width: 360px) {

    .testimonial-card {

      /* 220 x 391 */
      width: 220px;
      height: 391px;

      max-width: 220px;
      max-height: 391px;
    }

  }
</style>

<script>
  function testimonialCarousel(totalItems) {

    return {
      totalItems: totalItems,
      currentIndex: 3,
      visibleItems: 3,
      slideWidth: 0,
      moving: false,

      init() {
        this.$nextTick(() => {
          this.updateWidth();

          window.addEventListener(
            'resize',
            () => this.updateWidth()
          );
        });
      },

      updateWidth() {
        const slide =
          this.$refs.track.querySelector('.testimonial-slide');

        if (slide) {
          this.slideWidth =
            slide.getBoundingClientRect().width;
        }
      },

      next() {
        if (
          this.totalItems <= this.visibleItems ||
          this.moving
        ) {
          return;
        }

        this.moving = true;
        this.currentIndex++;
        this.move();
      },

      prev() {
        if (
          this.totalItems <= this.visibleItems ||
          this.moving
        ) {
          return;
        }

        this.moving = true;
        this.currentIndex--;
        this.move();
      },

      move() {
        this.$refs.track.style.transition =
          'transform 0.45s ease-in-out';

        this.$refs.track.style.transform =
          `translate3d(-${this.currentIndex * this.slideWidth}px, 0, 0)`;

        setTimeout(() => {

          if (
            this.currentIndex >=
            this.totalItems + this.visibleItems
          ) {

            this.currentIndex =
              this.visibleItems;

            this.$refs.track.style.transition =
              'none';

            this.$refs.track.style.transform =
              `translate3d(-${this.currentIndex * this.slideWidth}px, 0, 0)`;
          }

          /*
           * Lewat clone kiri
           */
          else if (
            this.currentIndex <
            this.visibleItems
          ) {

            this.currentIndex =
              this.totalItems +
              this.currentIndex;

            this.$refs.track.style.transition =
              'none';

            this.$refs.track.style.transform =
              `translate3d(-${this.currentIndex * this.slideWidth}px, 0, 0)`;
          }

          this.moving = false;

        }, 470);
      },

      get displayIndex() {
        return (
          (
            (
              this.currentIndex -
              this.visibleItems
            ) %
            this.totalItems +
            this.totalItems
          ) %
          this.totalItems
        ) + 1;
      }
    }
  }
</script>