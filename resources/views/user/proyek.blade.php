@extends('layouts.user')

@section('title', 'Proyek Kami - SATTVA Architecture')

@section('content')

<section
    class="pt-28
           pb-20
           bg-blueprint
           border-b
           border-[#EFE9E4]">

    <div class="max-w-7xl mx-auto px-6">

        {{-- =====================================================
             HEADER SECTION
        ====================================================== --}}
        <div class="text-center mb-14">

            <div
                class="text-xs
                       text-[#A67844]
                       font-extrabold
                       tracking-widest
                       uppercase
                       mb-3">

                PROYEK KAMI

            </div>


            <h1
                class="text-4xl
                       lg:text-5xl
                       font-black
                       mb-4
                       text-[#111827]
                       uppercase
                       tracking-wider">

                JELAJAHI KARYA KAMI

            </h1>


            <div
                class="w-16
                       h-[1.5px]
                       bg-[#C8A165]
                       mx-auto">

            </div>

        </div>



        {{-- =====================================================
             PROJECT GRID
        ====================================================== --}}
        <div
            class="flex
                   flex-wrap
                   justify-center
                   items-stretch
                   gap-10
                   lg:gap-14
                   pt-4">


            @foreach ($proyek as $kategori => $items)

            @php

            $first = $items->first();

            $gambar = ($first && $first->gambarproyek)
            ? asset('storage/' . $first->gambarproyek)
            : asset('storage/img/project-placeholder.jpg');

            $projectCount = $items->count();

            @endphp


            {{-- =================================================
                     PROJECT CARD
                ================================================== --}}
            <div
                class="offset-border-card
                           group
                           flex
                           flex-col
                           justify-between
                           w-full
                           sm:w-[420px]
                           lg:w-[400px]
                           xl:w-[430px]">


                {{-- =================================================
                         PHOTO
                    ================================================== --}}
                <div
                    class="aspect-video
                               w-full
                               overflow-hidden
                               bg-gray-50
                               border
                               border-gray-150">

                    <img
                        src="{{ $gambar }}"
                        alt="{{ $kategori }}"
                        class="w-full
                                   h-full
                                   object-cover
                                   group-hover:scale-105
                                   transition
                                   duration-500">

                </div>



                {{-- =================================================
                         INFO
                    ================================================== --}}
                <div
                    class="p-6
                               bg-[#3C2922]
                               text-[#F7F3EE]
                               border-t
                               border-[#C8A165]
                               mt-2
                               flex
                               flex-col
                               justify-between
                               flex-grow">


                    {{-- INFORMASI --}}
                    <div
                        class="space-y-2
                                   mb-6">

                        <h3
                            class="text-lg
                                       font-black
                                       text-white
                                       uppercase
                                       tracking-wider">

                            {{ $kategori }}

                        </h3>


                        <p
                            class="text-[10px]
                                       text-gray-300">

                            Total: {{ $projectCount }} Proyek Terdaftar

                        </p>

                    </div>



                    {{-- BUTTON --}}
                    <div>

                        @if ($kategori === 'Kontruksi')

                        <a
                            href="{{ route('user.proyek.kontruksi') }}"
                            class="inline-block
                                           px-5
                                           py-2.5
                                           bg-[#C8A165]
                                           hover:bg-[#6B4423]
                                           text-[#111827]
                                           hover:text-white
                                           text-[9px]
                                           font-bold
                                           tracking-widest
                                           uppercase
                                           transition
                                           duration-300">

                            LIHAT DETAIL

                        </a>


                        @elseif ($kategori === 'Desain Arsitektur')

                        <a
                            href="{{ route('user.proyek.desain-arsitektur') }}"
                            class="inline-block
                                           px-5
                                           py-2.5
                                           bg-[#C8A165]
                                           hover:bg-[#6B4423]
                                           text-[#111827]
                                           hover:text-white
                                           text-[9px]
                                           font-bold
                                           tracking-widest
                                           uppercase
                                           transition
                                           duration-300">

                            LIHAT DETAIL

                        </a>

                        @endif

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

@endsection