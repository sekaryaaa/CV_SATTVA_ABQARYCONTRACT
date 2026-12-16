@extends('layouts.user')

@section('title', 'Penghargaan - SATTVA Architecture')

@section('content')

{{-- SECTION: HERO --}}
<section class="pt-28 pb-12 bg-white border-b border-gray-100">
  <div class="max-w-3xl mx-auto text-center px-4">
    <span class="text-xs uppercase font-extrabold tracking-widest text-[#A67844]">PENGHARGAAN</span>
    <h1 class="text-4xl font-black text-[#3C2922] mt-2 mb-3 tracking-wide uppercase">Penghargaan dan Pencapaian</h1>
    <div class="w-16 h-[1.5px] bg-[#C8A165] mx-auto mb-4"></div>
    <p class="text-gray-600 text-xs sm:text-sm">
      Apresiasi dan pencapaian atas komitmen kami dalam menghadirkan mahakarya arsitektur terbaik.
    </p>
  </div>
</section>

{{-- SECTION: TIMELINE with Blueprint Background & Metallic Beam --}}
<section class="py-20 bg-blueprint relative overflow-hidden">

  {{-- Central Metallic Beam --}}
  <div class="timeline-beam"></div>

  <div class="max-w-5xl mx-auto px-4 relative space-y-20">

    @foreach ($penghargaan as $index => $item)
    <div class="flex flex-col md:flex-row items-center gap-8 md:gap-0 relative">

      {{-- LEFT COLUMN --}}
      <div class="w-full md:w-1/2 flex {{ $index % 2 == 0 ? 'md:justify-end md:pr-16' : 'md:justify-start md:pl-16 order-last' }}">
        <div class="bg-white border border-[#EFE9E4] p-6 shadow-sm hover:border-[#C8A165] hover:shadow-md transition duration-300 w-full max-w-md text-left relative">
          <!-- Brackets -->
          <div class="absolute -top-[1px] -left-[1px] w-2 h-2 border-t border-l border-[#C8A165]"></div>
          <div class="absolute -bottom-[1px] -right-[1px] w-2 h-2 border-b border-r border-[#C8A165]"></div>

          <span class="text-[8px] font-bold text-[#A67844] tracking-widest uppercase block mb-1">AWARD</span>
          <h3 class="text-sm font-black text-[#111827] mb-2 uppercase tracking-wide">{{ $item->nama }}</h3>
          <p class="text-xs text-gray-500 leading-relaxed mb-4 text-justify">{{ $item->deskripsi }}</p>

          {{-- PHOTO THUMBNAIL PREVIEWS (Asymmetric Style) --}}
          @if (!empty($item->foto))
          <div class="mt-4 pt-4 border-t border-gray-100 flex justify-center">
            @if(is_array($item->foto))
            <div class="grid grid-cols-3 gap-2 w-full">
              @foreach ($item->foto as $path)
              <a href="{{ asset('storage/' . $path) }}" target="_blank" class="block aspect-square overflow-hidden border border-gray-200 hover:border-[#C8A165] transition duration-200">
                <img src="{{ asset('storage/' . $path) }}" class="w-full h-full object-cover">
              </a>
              @endforeach
            </div>
            @else
            <div class="asymmetric-frame w-full max-w-sm p-1.5 bg-white">
              <a href="{{ asset('storage/' . $item->foto) }}" target="_blank" class="block aspect-[16/9] overflow-hidden border border-gray-100">
                <img src="{{ asset('storage/' . $item->foto) }}" class="w-full h-full object-cover">
              </a>
            </div>
            @endif
          </div>
          @else
          <p class="text-[10px] text-gray-400 italic">No image documentation</p>
          @endif
        </div>
      </div>

      {{-- CENTER MILESTONE BADGE (Gold Cylinder Block) --}}
      <div class="absolute left-1/2 -translate-x-1/2 z-10 hidden md:flex items-center justify-center">
        <div class="timeline-cylinder">
          {{ $item->tahun }}
        </div>
      </div>

      {{-- RIGHT COLUMN (Alternate display) --}}
      <div class="w-full md:w-1/2 {{ $index % 2 == 0 ? 'order-last' : '' }} hidden md:block">
        <div class="pl-16 flex justify-start">
          <span class="text-8xl font-black text-[#C8A165]/10 leading-none select-none tracking-tighter">{{ $item->tahun }}</span>
        </div>
      </div>

    </div>
    @endforeach

  </div>
</section>

<div class="text-center py-12 bg-white text-xs font-bold text-gray-400 uppercase tracking-widest border-t border-gray-100">
  Siap meraih lebih banyak pencapaian di masa depan.
</div>

@endsection