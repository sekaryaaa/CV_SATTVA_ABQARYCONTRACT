@extends('layouts.user')

@section('title', $proyek->namaproyek . ' - SATTVA Architecture')

@section('content')

<section class="pt-28 pb-16 bg-[#F7F3EE]/40 border-b border-[#EFE9E4]">
    <div class="max-w-7xl mx-auto px-6">

        {{-- BACK BUTTON --}}
        <div class="mb-8">
            <a href="{{ url()->previous() == url()->current() ? route('user.proyek') : url()->previous() }}"
                class="inline-flex items-center gap-2 text-xs font-bold text-[#3C2922] hover:text-[#C8A165] transition duration-200 bg-white px-5 py-2.5 border border-[#EFE9E4] shadow-sm tracking-wider uppercase">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        {{-- DETAIL WOOD HEADER (Image 4 Detail Page Style) --}}
        <div class="detail-wood-header mb-8 relative">
            <div class="absolute -top-[1px] -left-[1px] w-4 h-4 border-t border-l border-[#C8A165]"></div>
            <div class="absolute -bottom-[1px] -right-[1px] w-4 h-4 border-b border-r border-[#C8A165]"></div>

            <span class="text-xs uppercase font-extrabold text-[#C8A165] tracking-widest block mb-2">{{ $proyek->kategoriproyek }}</span>
            <h1 class="text-3xl md:text-4xl font-black text-[#3C2922] uppercase tracking-wide">
                {{ $proyek->namaproyek }}
            </h1>
            <p class="text-xs text-black-300 mt-2">📍 {{ $proyek->lokasi }}</p>
        </div>

        {{-- MAIN HERO COVER IMAGE WITH CHAT OVERLAYS --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center mb-10">
            <!-- Image (col-span-8) -->
            <div class="lg:col-span-8 w-full aspect-[16/9] overflow-hidden bg-gray-100 border border-[#EFE9E4] relative">
                <img src="{{ asset('storage/' . $proyek->gambarproyek) }}" class="w-full h-full object-cover" alt="{{ $proyek->namaproyek }}">
                <div class="absolute inset-0 bg-black/10"></div>
            </div>
            <!-- Chat bubble comments on the right (col-span-4) -->
            <div class="lg:col-span-4 space-y-4 text-left">
                <div class="chat-bubble-left">
                    <p class="text-[10px] font-bold text-[#C8A165] uppercase mb-1">KLIEN SATTVA</p>
                    <p class="text-xs text-gray-650 italic">"Desain dan hasil jadinya sangat memuaskan, sesuai spesifikasi awal!"</p>
                </div>
                <div class="chat-bubble-left">
                    <p class="text-[10px] font-bold text-[#A67844] uppercase mb-1">ARSITEK UTAMA</p>
                    <p class="text-xs text-gray-650 italic">"Kami mengedepankan presisi structural di setiap detail detailnya."</p>
                </div>
            </div>
        </div>

        {{-- 3 METRIC HIGHLIGHTS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 border border-[#EFE9E4] bg-white p-6 mb-10 text-center text-xs font-bold uppercase tracking-widest text-[#3C2922] divide-y md:divide-y-0 md:divide-x divide-[#EFE9E4]">
            <div class="py-2">10+ Tahun Pengalaman</div>
            <div class="py-2">50+ Proyek Terlaksana</div>
            <div class="py-2">98% Kepuasan Klien</div>
        </div>

        {{-- 2-COLUMN BALANCED GRID --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            {{-- WIDE LEFT COLUMN --}}
            <div class="lg:col-span-8 space-y-10">

                {{-- TITLE BLOCK / DESCRIPTION --}}
                <div class="bg-white border border-[#EFE9E4] p-8 space-y-6">
                    <div class="flex items-center justify-between text-xs font-semibold text-gray-500 border-b border-[#EFE9E4] pb-4">
                        <div class="flex items-center gap-6">
                            <!-- LIKE -->
                            <button id="likeBtn" class="flex items-center gap-2 hover:text-[#C8A165] transition">
                                <svg id="heartIcon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="{{ $isLiked ? '#EF4444' : 'none' }}" stroke="currentColor"
                                    class="w-5 h-5 {{ $isLiked ? 'text-red-600' : '' }}">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5
                                                 -1.935 0-3.597 1.126-4.312 2.733
                                                 -.715-1.607-2.377-2.733-4.313-2.733
                                                 C5.1 3.75 3 5.765 3 8.25
                                                 c0 7.22 9 12 9 12s9-4.78 9-12z" />
                                </svg>
                                <span id="likeCount">{{ $proyek->likes->count() }}</span>
                            </button>

                            <!-- COMMENT COUNT -->
                            <button id="commentBtn" class="flex items-center gap-2 hover:text-[#C8A165] transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M7 8h10M7 12h6m-6 8l-4-4V4a2 2 0 012-2h14a2 2 0 012 2v12a2 2 0 01-2 2H7z" />
                                </svg>
                                <span>{{ $proyek->komen->count() }}</span>
                            </button>

                            <!-- CONSULTATION -->
                            <a href="{{ route('konsultasi.index') }}" class="flex items-center gap-2 hover:text-[#C8A165] transition font-bold uppercase tracking-wider text-[10px]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4
                                    M7 13L5.4 5M7 13l-2 9
                                    m5-9v9m4-9v9
                                    m1-13h-6" />
                                </svg>
                                <span>Konsultasi</span>
                            </a>
                        </div>

                        {{-- STATUS --}}
                        <span class="px-3 py-1 text-[10px] font-extrabold uppercase tracking-widest border border-gray-200 {{ $proyek->status == 'selesai' ? 'text-green-700 bg-green-50' : 'text-gray-700 bg-gray-50' }}">
                            {{ $proyek->status }}
                        </span>
                    </div>

                    <p class="text-gray-600 text-xs sm:text-sm leading-relaxed text-justify whitespace-pre-line">
                        {{ $proyek->deskripsi }}
                    </p>
                </div>

                {{-- SPECIFICATIONS TABLE WITH FROSTED GLASS EFFECT --}}
                <div class="glass-spec p-8">
                    <h3 class="text-xs font-bold text-[#3C2922] uppercase tracking-wider mb-6 pb-2 border-b border-[#C8A165]/20">Spesifikasi Teknis</h3>
                    <table class="w-full text-xs text-gray-600">
                        <tbody class="divide-y divide-gray-100">
                            @if(isset($proyek->detail->style))
                            <tr>
                                <td class="font-bold py-3 w-1/3 text-[#111827]">Style / Gaya</td>
                                <td class="py-3">{{ $proyek->detail->style }}</td>
                            </tr>
                            @endif
                            @if(isset($proyek->detail->ukuran_tanah))
                            <tr>
                                <td class="font-bold py-3 text-[#111827]">Ukuran Tanah</td>
                                <td class="py-3">{{ $proyek->detail->ukuran_tanah }}</td>
                            </tr>
                            @endif
                            @if(isset($proyek->detail->luas_bangunan))
                            <tr>
                                <td class="font-bold py-3 text-[#111827]">Luas Bangunan</td>
                                <td class="py-3">{{ $proyek->detail->luas_bangunan }}</td>
                            </tr>
                            @endif
                            @if(isset($proyek->detail->jumlah_kamar_tidur))
                            <tr>
                                <td class="font-bold py-3 text-[#111827]">Kamar Tidur</td>
                                <td class="py-3">{{ $proyek->detail->jumlah_kamar_tidur }}</td>
                            </tr>
                            @endif
                            @if(isset($proyek->detail->jumlah_kamar_mandi))
                            <tr>
                                <td class="font-bold py-3 text-[#111827]">Kamar Mandi</td>
                                <td class="py-3">{{ $proyek->detail->jumlah_kamar_mandi }}</td>
                            </tr>
                            @endif
                            @if(isset($proyek->detail->jumlah_powder_room))
                            <tr>
                                <td class="font-bold py-3 text-[#111827]">Powder Room</td>
                                <td class="py-3">{{ $proyek->detail->jumlah_powder_room }}</td>
                            </tr>
                            @endif
                            @if(isset($proyek->detail->jumlah_maid_room))
                            <tr>
                                <td class="font-bold py-3 text-[#111827]">Kamar Asisten</td>
                                <td class="py-3">{{ $proyek->detail->jumlah_maid_room }}</td>
                            </tr>
                            @endif
                            @if(isset($proyek->detail->jumlah_mobil))
                            <tr>
                                <td class="font-bold py-3 text-[#111827]">Kapasitas Garasi (Mobil)</td>
                                <td class="py-3">{{ $proyek->detail->jumlah_mobil }}</td>
                            </tr>
                            @endif
                            @if(isset($proyek->detail->jumlah_lantai))
                            <tr>
                                <td class="font-bold py-3 text-[#111827]">Jumlah Lantai</td>
                                <td class="py-3">{{ $proyek->detail->jumlah_lantai }}</td>
                            </tr>
                            @endif
                            @if(isset($proyek->detail->daya_listrik))
                            <tr>
                                <td class="font-bold py-3 text-[#111827]">Daya Listrik</td>
                                <td class="py-3">{{ $proyek->detail->daya_listrik }}</td>
                            </tr>
                            @endif
                            @if(isset($proyek->detail->sumber_air))
                            <tr>
                                <td class="font-bold py-3 text-[#111827]">Sumber Air</td>
                                <td class="py-3">{{ $proyek->detail->sumber_air }}</td>
                            </tr>
                            @endif
                            @if(isset($proyek->detail->material_utama))
                            <tr>
                                <td class="font-bold py-3 text-[#111827]">Material Utama</td>
                                <td class="py-3">{{ $proyek->detail->material_utama }}</td>
                            </tr>
                            @endif
                            @if(isset($proyek->detail->keterangan_lain))
                            <tr>
                                <td class="font-bold py-3 text-[#111827]">Keterangan Lain</td>
                                <td class="py-3 whitespace-pre-line leading-relaxed">{{ $proyek->detail->keterangan_lain }}</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                {{-- MULTI-PHOTO BLUEPRINT GALLERY SLIDER --}}
                @if($proyek->galeri && $proyek->galeri->count() > 0)
                <div class="bg-white border border-[#EFE9E4] p-8" x-data="{ openLightbox: false, activeImage: '' }">
                    <h3 class="text-xs font-bold text-[#3C2922] mb-6 flex items-center gap-2 uppercase tracking-wider pb-2 border-b border-[#EFE9E4]">
                        <i class="fa-regular fa-images text-[#C8A165]"></i>
                        Galeri Desain & Cetak Biru
                    </h3>

                    <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-thin scrollbar-thumb-gray-300">
                        @foreach($proyek->galeri as $g)
                        <div class="w-64 aspect-[4/3] flex-shrink-0 cursor-pointer overflow-hidden border border-[#EFE9E4]">
                            <img src="{{ asset('storage/' . $g->foto) }}" class="w-full h-full object-cover hover:scale-102 transition duration-500">
                        </div>
                        @endforeach
                    </div>

                    <!-- Lightbox Modal -->
                    <div x-show="openLightbox" x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 p-4" @keydown.escape.window="openLightbox = false" style="display: none;">
                        <button @click="openLightbox = false" class="absolute top-6 right-6 text-white text-3xl hover:text-gray-300 transition">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                        <img :src="activeImage" class="max-w-full max-h-[85vh] object-contain">
                    </div>
                </div>
                @endif

                {{-- HTML5 VIDEO WITH GOLD BORDERS --}}
                @if($proyek->video)
                <div class="bg-white border border-[#EFE9E4] p-8">
                    <h3 class="text-xs font-bold text-[#3C2922] mb-6 flex items-center gap-2 uppercase tracking-wider pb-2 border-b border-[#EFE9E4]">
                        <i class="fa-solid fa-video text-[#C8A165]"></i>
                        Dokumentasi Video Proyek
                    </h3>
                    <div class="relative w-full overflow-hidden bg-black aspect-video max-w-3xl mx-auto border border-[#C8A165]/35 shadow-lg">
                        <video class="w-full h-full" controls preload="metadata">
                            <source src="{{ asset('storage/' . $proyek->video) }}" type="video/mp4">
                            Browser Anda tidak mendukung tag video.
                        </video>
                    </div>
                </div>
                @endif

                {{-- FAQ ACCORDION --}}
                @if($faqproyek && $faqproyek->count() > 0)
                <div class="bg-white border border-[#EFE9E4] p-8">
                    <h3 class="text-xs font-bold text-[#3C2922] mb-6 flex items-center gap-2 uppercase tracking-wider pb-2 border-b border-[#EFE9E4]">
                        <i class="fa-solid fa-circle-question text-[#C8A165]"></i>
                        Tanya Jawab Terkait Proyek
                    </h3>

                    <div class="space-y-3" x-data="{ activeFaq: null }">
                        @foreach($faqproyek as $index => $faq)
                        <div class="border border-[#EFE9E4] bg-white transition duration-300">
                            <button class="w-full flex items-center justify-between p-4 hover:bg-[#F7F3EE]/30 text-left font-bold text-gray-800 text-xs sm:text-sm transition-colors duration-200"
                                @click="activeFaq = (activeFaq === {{ $index }} ? null : {{ $index }})">
                                <span>{{ $faq->pertanyaan }}</span>
                                <i class="fa-solid fa-chevron-down transition-transform text-[#C8A165] text-xs" :class="{ 'rotate-180': activeFaq === {{ $index }} }"></i>
                            </button>
                            <div class="transition-all duration-300 max-h-0 overflow-hidden"
                                :style="activeFaq === {{ $index }} ? 'max-height: 500px' : ''">
                                <div class="p-4 text-xs text-gray-500 border-t border-[#EFE9E4] bg-white leading-relaxed">
                                    {{ $faq->jawaban }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>

            {{-- STICKY RIGHT COLUMN (col-span-4) --}}
            <div class="lg:col-span-4 lg:sticky lg:top-28 space-y-8">

                {{-- RELATED PROJECTS RECOMMENDATIONS --}}
                @if($rekomendasi && $rekomendasi->count() > 0)
                <div class="bg-white border border-[#EFE9E4] p-6 shadow-sm overflow-hidden">

                    <h3 class="text-xs font-bold text-[#111827] uppercase tracking-wider mb-6 pb-2 border-b border-[#EFE9E4]">
                        Rekomendasi Proyek
                    </h3>

                    <div class="space-y-4">

                        @foreach($rekomendasi as $rek)

                        <a href="{{ route('user.proyek.proyek_detail', $rek->proyek_id) }}"
                            class="flex gap-4 group min-w-0 w-full overflow-hidden">

                            {{-- IMAGE --}}
                            <div class="w-20 h-20 min-w-[5rem] flex-shrink-0 bg-gray-100 overflow-hidden border border-[#EFE9E4]">
                                <img
                                    src="{{ $rek->gambarproyek
                        ? asset('storage/' . $rek->gambarproyek)
                        : asset('storage/img/project-placeholder.jpg') }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                    alt="{{ $rek->namaproyek }}">
                            </div>

                            {{-- TEXT --}}
                            <div class="flex-1 min-w-0 flex flex-col justify-center text-left overflow-hidden">

                                {{-- CATEGORY --}}
                                <span class="block text-[8px] font-bold text-[#C8A165] uppercase tracking-wider truncate">
                                    {{ $rek->kategoriproyek }}
                                </span>

                                {{-- PROJECT NAME --}}
                                <h4
                                    class="block text-xs font-bold text-gray-800 group-hover:text-[#C8A165] transition mt-0.5 uppercase tracking-wide truncate"
                                    title="{{ $rek->namaproyek }}">
                                    {{ $rek->namaproyek }}
                                </h4>

                                {{-- LOCATION --}}
                                <p
                                    class="text-[10px] text-gray-400 mt-1 truncate"
                                    title="{{ $rek->lokasi }}">
                                    📍 {{ $rek->lokasi }}
                                </p>

                            </div>

                        </a>

                        @endforeach

                    </div>
                </div>
                @endif

                {{-- TEAM CHIPS --}}
                <div class="bg-white border border-[#EFE9E4] p-6 shadow-sm">
                    <h3 class="text-xs font-bold text-[#3C2922] uppercase tracking-wider mb-6 pb-2 border-b border-[#EFE9E4]">Tim Ahli Proyek</h3>
                    <div class="space-y-3">
                        @forelse ($proyek->karyawan as $karyawan)
                        <div class="flex items-center gap-3 border border-[#EFE9E4] p-3 bg-[#F7F3EE]/30">
                            <div class="w-8 h-8 overflow-hidden border border-gray-200 bg-gray-100 flex-shrink-0">
                                <img src="{{ asset('storage/' . $karyawan->foto) }}" class="w-full h-full object-cover" alt="{{ $karyawan->nama }}">
                            </div>
                            <div class="text-left min-w-0">
                                <p class="font-bold text-[10px] text-gray-800 truncate">{{ $karyawan->nama }}</p>
                                <p class="text-[8px] text-gray-450 font-bold uppercase tracking-wider mt-0.5 truncate">{{ $karyawan->tim }}</p>
                            </div>
                        </div>
                        @empty
                        <p class="text-[10px] text-gray-400 italic text-left">Belum ada tim terdaftar.</p>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>

        {{-- COMPRESSED FEEDBACK SECTION (2-Column Grid with Stars next to reviews title) --}}
        <div id="ulasan" class="grid grid-cols-1 lg:grid-cols-2 gap-10 bg-white border border-[#EFE9E4] p-8 mt-10">

            {{-- LEFT COLUMN: EXISTING REVIEWS --}}
            <div class="space-y-6">
                <div class="flex items-center justify-between pb-2 border-b border-[#EFE9E4]">
                    <h3 class="text-xs font-bold text-[#3C2922] uppercase tracking-wider">Ulasan & Umpan Balik</h3>
                    <!-- Gold star rating preview next to title -->
                    <div class="flex text-[#C8A165] text-xs">
                        ★★★★★
                    </div>
                </div>

                @php
                $ratingCollection = $proyek->komen->whereNotNull('rating');
                $totalUlasan = $ratingCollection->count();
                $avgRating = $totalUlasan > 0 ? round($ratingCollection->avg('rating'), 1) : 0;
                @endphp

                <div class="flex items-center gap-6 bg-[#F7F3EE]/40 p-4 border border-[#EFE9E4] text-left">
                    <div class="text-4xl font-black text-[#6B4423]">
                        {{ $avgRating }}
                    </div>
                    <div>
                        <div class="flex text-[#C8A165] text-base mb-1">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <=floor($avgRating))
                                ★
                                @else
                                <span class="text-gray-200">★</span>
                                @endif
                                @endfor
                        </div>
                        <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">
                            {{ $avgRating }} dari 5 • {{ $totalUlasan }} ulasan
                        </p>
                    </div>
                </div>

                <div class="space-y-4 max-h-[360px] overflow-y-auto pr-2">
                    @forelse ($proyek->komen as $item)
                    <div class="border border-[#EFE9E4] p-4 bg-gray-50/20 text-left">
                        <div class="flex text-[#C8A165] text-xs mb-1">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <=$item->rating)
                                ★
                                @else
                                <span class="text-gray-200">★</span>
                                @endif
                                @endfor
                        </div>
                        <p class="font-bold text-xs text-gray-800">{{ $item->nama }}</p>
                        <p class="text-[10px] text-gray-400 mb-2">{{ $item->created_at->format('d M Y') }}</p>
                        <p class="text-xs text-gray-600 leading-relaxed text-justify">{{ $item->isi }}</p>

                        @if($item->balasan)
                        <div class="bg-white border-l border-[#C8A165] p-3 mt-3 text-xs">
                            <p class="font-bold text-gray-800">Admin</p>
                            <p class="text-[10px] text-gray-400 mb-1">{{ $item->balasan->created_at->format('d M Y') }}</p>
                            <p class="text-gray-650 leading-relaxed">{{ $item->balasan->balasan }}</p>
                        </div>
                        @endif
                    </div>
                    @empty
                    <p class="text-gray-400 text-xs italic text-left">Belum ada ulasan.</p>
                    @endforelse
                </div>
            </div>

            {{-- RIGHT COLUMN: COMPACT FORM INPUT --}}
            <div class="space-y-6">
                <h3 class="text-xs font-bold text-[#3C2922] uppercase tracking-wider pb-2 border-b border-[#EFE9E4]">Kirim Umpan Balik</h3>

                <form action="{{ route('komen.store') }}" method="POST" class="space-y-4 text-left">
                    @csrf
                    <input type="hidden" name="proyek_id" value="{{ $proyek->proyek_id }}">
                    <input type="hidden" name="rating" id="ratingValue">

                    <div class="flex items-center gap-4">
                        <span class="text-[10px] font-bold text-[#3C2922] uppercase tracking-wider">Ulasan Anda:</span>
                        <div id="starRating" class="flex gap-1 text-2xl cursor-pointer">
                            @for ($i = 1; $i <= 5; $i++)
                                <span data-value="{{ $i }}" class="star text-gray-200 select-none transition">★</span>
                                @endfor
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-[#3C2922] uppercase tracking-wider">Nama Lengkap</label>
                            <input type="text" name="nama" required
                                class="w-full border border-gray-200 px-4 py-2 text-xs bg-gray-50/50 text-gray-700 focus:outline-none focus:border-[#3C2922] focus:ring-0"
                                placeholder="Nama Anda">
                        </div>

                        <div class="space-y-1">
                            <label class="text-[10px] font-bold text-[#3C2922] uppercase tracking-wider">Alamat Email</label>
                            <input type="email" name="email" required
                                class="w-full border border-gray-200 px-4 py-2 text-xs bg-gray-50/50 text-gray-700 focus:outline-none focus:border-[#3C2922] focus:ring-0"
                                placeholder="Email Anda">
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-[#3C2922] uppercase tracking-wider">Ulasan / Pertanyaan</label>
                        <textarea name="isi" rows="4" required
                            class="w-full border border-gray-200 px-4 py-2 text-xs bg-gray-50/50 text-gray-700 focus:outline-none focus:border-[#3C2922] focus:ring-0"
                            placeholder="Tulis ulasan atau tanggapan Anda..."></textarea>
                    </div>

                    <button type="submit" class="w-full bg-[#3C2922] hover:bg-[#C8A165] hover:text-[#3C2922] text-[#F7F3EE] font-bold py-3 text-xs uppercase tracking-widest transition duration-300">
                        Kirim Ulasan
                    </button>
                </form>
            </div>

        </div>

    </div>
</section>

{{-- ================= SCRIPT STAR RATING ================= --}}
<script>
    const stars = document.querySelectorAll('.star');
    const ratingInput = document.getElementById('ratingValue');

    stars.forEach(star => {
        star.addEventListener('click', () => {
            const rating = star.dataset.value;
            ratingInput.value = rating;

            stars.forEach(s => {
                s.classList.remove('text-[#C8A165]');
                s.classList.add('text-gray-200');

                if (s.dataset.value <= rating) {
                    s.classList.remove('text-gray-200');
                    s.classList.add('text-[#C8A165]');
                }
            });
        });
    });
</script>

{{-- ================= SCRIPT LIKE BUTTON ================= --}}
<script>
    document.getElementById('likeBtn').addEventListener('click', function() {
        const heart = document.getElementById('heartIcon');
        const countEl = document.getElementById('likeCount');
        const proyekId = {
            {
                $proyek - > proyek_id
            }
        };

        fetch(`/proyek/${proyekId}/like`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                countEl.innerText = data.count;

                if (data.liked) {
                    heart.setAttribute('fill', '#EF4444');
                    heart.classList.add('text-red-600');
                } else {
                    heart.setAttribute('fill', 'none');
                    heart.classList.remove('text-red-600');
                }
            });
    });

    // SCROLL KOMENTAR
    document.getElementById('commentBtn').addEventListener('click', () => {
        document.getElementById('ulasan').scrollIntoView({
            behavior: 'smooth'
        });
    });
</script>

@endsection