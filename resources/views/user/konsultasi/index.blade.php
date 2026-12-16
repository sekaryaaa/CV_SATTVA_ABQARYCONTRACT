@extends('layouts.user')

@section('title', 'Konsultasi & Pemesanan - SATTVA Architecture')

@section('content')

    <div class="bg-blueprint pt-28 pb-20">
        <div class="max-w-6xl mx-auto px-4">

            {{-- JUDUL --}}
            <div class="text-center mb-16">
                <span class="text-xs uppercase font-extrabold tracking-widest text-[#A67844]">KONSULTASI</span>
                <h1 class="text-4xl font-black mb-3 text-[#111827] uppercase tracking-wide mt-2">Konsultasi & Pemesanan</h1>
                <div class="w-16 h-[1.5px] bg-[#C8A165] mx-auto mb-4"></div>
                <p class="text-gray-600 text-xs sm:text-sm">
                    Konsultasikan proyek impian Anda langsung dengan Customer Service kami.
                </p>
            </div>

            {{-- LIST CS --}}
            <div class="flex justify-center mb-16">
                <div class="inline-grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                    @foreach ($cs as $item)
                        <div class="bg-white border border-[#EFE9E4] p-6 text-center group transition duration-300 hover:border-[#C8A165]">
                            {{-- FOTO (Sharp Portrait Card) --}}
                            <div class="w-28 h-28 mx-auto overflow-hidden border border-[#EFE9E4] mb-4">
                                <img src="{{ asset('storage/' . $item->foto) }}" class="w-full h-full object-cover group-hover:scale-102 transition duration-500">
                            </div>

                            {{-- NAMA --}}
                            <p class="font-extrabold text-sm text-[#111827] uppercase tracking-wider mb-4">
                                {{ $item->nama }}
                            </p>

                            {{-- BUTTON WA --}}
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->notelepon) }}"
                               target="_blank"
                               class="inline-flex items-center justify-center gap-2 bg-[#6B4423] hover:bg-[#C8A165] hover:text-[#111827] text-white px-5 py-2.5 font-bold text-[10px] tracking-widest uppercase transition duration-300">
                                WhatsApp
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- FORM KONSULTASI WITH GLASSMORPHISM --}}
            <form action="{{ route('order.store') }}" method="POST"
                class="max-w-4xl mx-auto glass-spec p-8 sm:p-12 space-y-6 relative">
                <div class="absolute -top-[1px] -left-[1px] w-3 h-3 border-t border-l border-[#C8A165]"></div>
                <div class="absolute -bottom-[1px] -right-[1px] w-3 h-3 border-b border-r border-[#C8A165]"></div>
                
                <h2 class="text-xl font-black text-center text-[#111827] uppercase tracking-wider mb-6 pb-2 border-b border-[#EFE9E4]">Form Order Jasa</h2>
                @csrf

                {{-- ROW 1 --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-[#3C2922] uppercase tracking-wider">Nama Lengkap</label>
                        <input type="text" name="nama" required
                            class="w-full border border-gray-200 px-4 py-2 text-xs focus:outline-none focus:border-[#C8A165] bg-white/70 text-gray-700 font-medium"
                            placeholder="Nama Lengkap">
                    </div>

                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-[#3C2922] uppercase tracking-wider">Alamat Email</label>
                        <input type="email" name="email" required 
                            class="w-full border border-gray-200 px-4 py-2 text-xs focus:outline-none focus:border-[#C8A165] bg-white/70 text-gray-700 font-medium"
                            placeholder="Email Aktif">
                    </div>

                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-[#3C2922] uppercase tracking-wider">No WhatsApp</label>
                        <input type="text" name="notelepon" required 
                            class="w-full border border-gray-200 px-4 py-2 text-xs focus:outline-none focus:border-[#C8A165] bg-white/70 text-gray-700 font-medium"
                            placeholder="No. HP/WhatsApp">
                    </div>
                </div>

                {{-- ROW 2 --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-[#3C2922] uppercase tracking-wider">Jenis Proyek</label>
                        <select name="jenis" class="w-full border border-gray-200 px-3 py-2 text-xs focus:outline-none focus:border-[#C8A165] bg-white/70 text-gray-700 font-medium" required>
                            <option value="">Pilih Jenis Proyek</option>
                            <option>Rumah</option>
                            <option>Kantor</option>
                            <option>Kafe</option>
                            <option>Taman</option>
                            <option>Interior</option>
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-[#3C2922] uppercase tracking-wider">Kategori Proyek</label>
                        <select name="kategori" class="w-full border border-gray-200 px-3 py-2 text-xs focus:outline-none focus:border-[#C8A165] bg-white/70 text-gray-700 font-medium" required>
                            <option value="">Pilih Kategori</option>
                            <option>Kontruksi</option>
                            <option>Desain Arsitektur</option>
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-[#3C2922] uppercase tracking-wider">Tingkat Urgensi</label>
                        <select name="tingkat_urgensi" class="w-full border border-gray-200 px-3 py-2 text-xs focus:outline-none focus:border-[#C8A165] bg-white/70 text-gray-700 font-medium" required>
                            <option value="">Pilih Urgensi</option>
                            <option value="Low">Biasa</option>
                            <option value="Medium">Penting</option>
                            <option value="High">Sangat Mendesak</option>
                        </select>
                    </div>
                </div>

                {{-- BUTTON --}}
                <div class="pt-4">
                    <button class="w-full bg-[#6B4423] hover:bg-[#C8A165] hover:text-[#111827] text-white font-bold py-3 text-xs uppercase tracking-widest transition duration-300">
                        Kirim Konsultasi
                    </button>
                </div>
            </form>

        </div>
    </div>

    @if(session('success'))
    <script>
        alert("Terima kasih! Permintaan order jasa Anda berhasil dikirim. Tim CV SATTVA akan segera menghubungi Anda.");
    </script>
    @endif
@endsection