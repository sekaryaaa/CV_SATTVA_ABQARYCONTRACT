@extends('layouts.user')

@section('title', 'Kontak - CV SATTVA')

@section('content')
<div class="bg-blueprint pt-28 pb-16">
    <div class="max-w-7xl mx-auto px-4">

        {{-- JUDUL HALAMAN --}}
        <div class="text-center mb-12">
            <span class="text-xs uppercase font-extrabold tracking-widest text-[#A67844]">KONTAK KAMI</span>
            <h1 class="text-4xl font-black text-[#3C2922] uppercase tracking-wide mb-2 mt-2">Hubungi Kami</h1>
            <div class="w-16 h-[1.5px] bg-[#C8A165] mx-auto"></div>
            <p class="text-gray-600 mt-3 text-xs sm:text-sm">Mulai konsultasi arsitektur Anda bersama tim ahli SATTVA Architecture.</p>
        </div>

        {{-- GRID UTAMA: KIRI (INFO & FORM) | KANAN (MAPS) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            {{-- ==================== SISI KIRI (7 KOLOM) ==================== --}}
            <div class="lg:col-span-7 space-y-8 text-left">

                {{-- KARTU INFO KONTAK & BARCODE WA --}}
                @foreach ($kontak as $item)
                <div class="bg-white border border-gray-200 p-6 flex flex-col sm:flex-row gap-6 items-center relative">
                    <div class="absolute -top-[1px] -left-[1px] w-2 h-2 border-t border-l border-[#C8A165]"></div>
                    <div class="absolute -bottom-[1px] -right-[1px] w-2 h-2 border-b border-r border-[#C8A165]"></div>

                    {{-- Foto Kantor / Perusahaan --}}
                    <div class="w-full sm:w-1/2 h-44 overflow-hidden bg-gray-100 border border-gray-200">
                        @if ($item->foto)
                        <img src="{{ asset('storage/'.$item->foto) }}" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 bg-gray-50">
                            <i class="fa-regular fa-building text-3xl mb-1"></i>
                            <span class="text-xs">Foto Kantor</span>
                        </div>
                        @endif
                    </div>

                    {{-- Detail Teks + Barcode WA --}}
                    <div class="w-full sm:w-1/2 flex flex-col justify-between h-full">
                        <div>
                            <h2 class="text-xl font-black text-[#3C2922] mb-3 uppercase tracking-wide">Kantor {{ $item->kantor }}</h2>

                            <div class="space-y-2 mb-4">
                                <div class="flex items-center text-gray-600">
                                    <i class="fa-regular fa-envelope text-[#C8A165] w-5"></i>
                                    <span class="text-xs font-semibold ml-2">{{ $item->email }}</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <i class="fa-solid fa-phone text-[#C8A165] w-5"></i>
                                    <span class="text-xs font-semibold ml-2">{{ $item->notelepon }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Fitur QR Code / Barcode WA Dinamis --}}
                        @if($item->linkwa || $item->fotoqr)
                        <div class="flex items-center gap-3 bg-[#F7F3EE]/50 p-3 border border-[#C8A165]/30">
                            <div class="w-14 h-14 bg-white p-1 border border-gray-250 flex-shrink-0">
                                @if($item->fotoqr)
                                <img src="{{ asset('storage/'.$item->fotoqr) }}" alt="QR WhatsApp" class="w-full h-full object-cover">
                                @else
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=https://wa.me/{{ $item->linkwa }}" alt="QR WhatsApp" class="w-full h-full">
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold text-[#3C2922] uppercase">Scan Barcode WA</p>
                                <p class="text-[9px] text-gray-500 truncate">
                                    @if($item->linkwa)
                                    <a href="https://wa.me/{{ $item->linkwa }}" target="_blank" class="text-blue-600 hover:underline font-bold">Klik di sini</a> untuk chat.
                                    @else
                                    WhatsApp respon cepat.
                                    @endif
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach

                {{-- FORM ORDER JASA --}}
                <div class="bg-white border border-gray-200 p-8 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-[3px] bg-[#6B4423]"></div>
                    <div class="absolute -bottom-[1px] -right-[1px] w-3 h-3 border-b border-r border-[#C8A165]"></div>

                    <div class="mb-6 border-b border-gray-100 pb-4">
                        <h2 class="text-xl font-black text-[#3C2922] uppercase tracking-wider">
                            <i class="fa-solid fa-file-signature text-[#C8A165] mr-2"></i>Formulir Pemesanan Jasa
                        </h2>
                        <p class="text-xs text-gray-400 mt-1">Lengkapi data Anda, tim arsitek kami akan segera menghubungi Anda kembali.</p>
                    </div>

                    <form action="{{ route('order.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-[10px] font-bold text-[#3C2922] uppercase tracking-wider mb-1">Nama Lengkap</label>
                            <input type="text" name="nama" value="{{ old('nama') }}" class="w-full border border-gray-200 px-4 py-2 text-xs focus:outline-none focus:border-[#C8A165] bg-gray-50/50" placeholder="Masukkan nama lengkap Anda" required>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-[#3C2922] uppercase tracking-wider mb-1">Alamat Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="w-full border border-gray-200 px-4 py-2 text-xs focus:outline-none focus:border-[#C8A165] bg-gray-50/50" placeholder="nama@email.com" required>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-[#3C2922] uppercase tracking-wider mb-1">No. WhatsApp / Telepon</label>
                            <input type="text" name="notelepon" value="{{ old('notelepon') }}" class="w-full border border-gray-200 px-4 py-2 text-xs focus:outline-none focus:border-[#C8A165] bg-gray-50/50" placeholder="Contoh: 08123456789" required>
                        </div>

                        {{-- TAMBAHAN: TINGKAT URGENSI PROYEK --}}
                        <div>
                            <label class="block text-[10px] font-bold text-[#3C2922] uppercase tracking-wider mb-1">
                                <i class="fa-solid fa-triangle-exclamation text-[#C8A165] mr-1"></i> Tingkat Kepentingan / Urgensi
                            </label>
                            <select name="tingkat_urgensi" class="w-full border border-gray-200 px-3 py-2 text-xs focus:outline-none focus:border-[#C8A165] bg-gray-50/50 text-gray-700" required>
                                <option value="">-- Pilih Tingkat Urgensi --</option>
                                <option value="Low" {{ old('tingkat_urgensi') == 'Low' ? 'selected' : '' }}>Biasa (Rencana Jangka Panjang)</option>
                                <option value="Medium" {{ old('tingkat_urgensi') == 'Medium' ? 'selected' : '' }}>Penting (Butuh Penanganan Segera)</option>
                                <option value="High" {{ old('tingkat_urgensi') == 'High' ? 'selected' : '' }}>Sangat Mendesak (Prioritas Utama)</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-bold text-[#3C2922] uppercase tracking-wider mb-1">Kategori Proyek</label>
                                <select name="kategori" class="w-full border border-gray-200 px-3 py-2 text-xs focus:outline-none focus:border-[#C8A165] bg-gray-50/50 text-gray-700" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="Kontruksi">Konstruksi</option>
                                    <option value="Desain Arsitektur">Desain Arsitektur</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-[#3C2922] uppercase tracking-wider mb-1">Jenis Proyek</label>
                                <select name="jenis" class="w-full border border-gray-200 px-3 py-2 text-xs focus:outline-none focus:border-[#C8A165] bg-gray-50/50 text-gray-700" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="Rumah">Rumah</option>
                                    <option value="Kantor">Kantor</option>
                                    <option value="Kafe">Kafe</option>
                                    <option value="Taman">Taman</option>
                                    <option value="Interior">Interior</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full bg-[#6B4423] hover:bg-[#C8A165] hover:text-[#111827] text-white font-bold py-3 text-xs uppercase tracking-widest transition duration-300 flex items-center justify-center gap-2">
                                <i class="fa-regular fa-paper-plane"></i> KIRIM PEMESANAN
                            </button>
                        </div>
                    </form>
                </div>

                {{-- POP-UP NOTIFIKASI SUKSES (SWEETALERT / JAVASCRIPT ALERT) --}}
                @if(session('success'))
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                    Swal.fire({
                        title: 'Berhasil Terkirim!',
                        text: "{{ session('success') }}",
                        icon: 'success',
                        confirmButtonColor: '#6B4423',
                        confirmButtonText: 'Selesai'
                    });
                </script>
                @endif

            </div> {{-- Penutup tag div yang tadinya hilang ada di sini --}}

            {{-- ==================== SISI KANAN (5 KOLOM) ==================== --}}
            <div class="lg:col-span-5 w-full lg:sticky lg:top-28 text-left">
                <div class="bg-white border border-gray-200 p-4 flex flex-col relative shadow-sm">
                    <div class="absolute -top-[1px] -left-[1px] w-2 h-2 border-t border-l border-[#C8A165]"></div>
                    <div class="absolute -bottom-[1px] -right-[1px] w-2 h-2 border-b border-r border-[#C8A165]"></div>

                    <div class="flex items-center gap-2 mb-3 px-2">
                        <i class="fa-solid fa-map-location-dot text-[#C8A165] text-lg"></i>
                        <span class="font-bold text-[#3C2922] text-xs sm:text-sm uppercase tracking-wider">Lokasi Kantor Kami</span>
                    </div>

                    {{-- WADAH UTAMA MAPS --}}
                    <div class="w-full overflow-hidden border border-gray-200 bg-gray-50 relative aspect-[4/5] sm:aspect-[4/3] lg:h-[550px]">
                        @php
                        $firstContact = $kontak->first();
                        @endphp

                        @if($firstContact && $firstContact->linkmaps)
                        @if(str_contains($firstContact->linkmaps, '<iframe'))
                            @php
                            $fixedIframe=preg_replace('/width="\d+" /', 'width="100%" ' , $firstContact->linkmaps);
                            $fixedIframe = preg_replace('/height="\d+"/', 'height="100%"', $fixedIframe);
                            $fixedIframe = preg_replace('/style="[^"]*"/', '', $fixedIframe);
                            $fixedIframe = str_replace('<iframe', '<iframe class="absolute inset-0 w-full h-full border-0"' , $fixedIframe);
                                @endphp
                                {!! $fixedIframe !!}
                                @else
                                <iframe
                                src="{{ $firstContact->linkmaps }}"
                                class="absolute inset-0 w-full h-full border-0"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                                @endif
                                @else
                                <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 p-6 text-center">
                                    <i class="fa-solid fa-map-pin text-4xl mb-2 text-gray-300"></i>
                                    <span class="text-xs">Peta lokasi belum diatur oleh admin</span>
                                </div>
                                @endif
                    </div>
                </div>
            </div>

        </div> {{-- Penutup Grid Utama --}}
    </div>
</div>
@endsection