@extends('layouts.admin')

@section('title', 'Daftar Komen Pengguna - CV SATTVA')

@section('content')
<div class="container mx-auto px-4 py-6">

    <div class="pb-6 mb-8 border-b border-gray-100">
        <h2 class="text-3xl font-extrabold text-[#3C2922] tracking-wide">Daftar Ulasan Pengguna</h2>
        <p class="text-sm text-gray-500 mt-1">Pantau, analisis, dan berikan tanggapan langsung terhadap ulasan proyek dari pengguna.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between relative overflow-hidden">
            <div class="absolute top-0 left-0 bottom-0 w-1.5 bg-[#3C2922]"></div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total Ulasan</p>
                <h3 class="text-3xl font-black text-[#3C2922] mt-1">{{ $totalKomen }}</h3>
            </div>
            <div class="w-11 h-11 bg-[#3C2922]/5 rounded-xl flex items-center justify-center text-[#3C2922] text-lg">
                <i class="fa-solid fa-comments"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between relative overflow-hidden">
            <div class="absolute top-0 left-0 bottom-0 w-1.5 bg-emerald-500"></div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Sudah Dibalas</p>
                <h3 class="text-3xl font-black text-emerald-600 mt-1">{{ $sudahDibalas }}</h3>
            </div>
            <div class="w-11 h-11 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-500 text-lg">
                <i class="fa-solid fa-comment-check"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between relative overflow-hidden">
            <div class="absolute top-0 left-0 bottom-0 w-1.5 bg-rose-500"></div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Belum Dibalas</p>
                <h3 class="text-3xl font-black text-rose-600 mt-1">{{ $belumDibalas }}</h3>
            </div>
            <div class="w-11 h-11 bg-rose-50 rounded-xl flex items-center justify-center text-rose-500 text-lg">
                <i class="fa-solid fa-comment-slash"></i>
            </div>
        </div>
    </div>

    {{-- Flash message --}}
    @if (session('success'))
    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-semibold flex items-center gap-2 shadow-sm">
        <i class="fa-solid fa-circle-check text-emerald-600"></i>
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        @forelse ($komen as $item)
        <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between relative overflow-hidden group">

            {{-- Aksen Garis Atas Mewah --}}
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-[#3C2922] group-hover:bg-[#C8A165] transition-colors"></div>

            <div>
                <div class="mb-4 flex items-center justify-between bg-[#F7F3EE] px-3 py-2 rounded-xl border border-[#C8A165]/10">
                    <span class="text-xs font-bold text-[#3C2922] truncate max-w-[60%]">
                        <i class="fa-solid fa-laptop-code text-[#C8A165] mr-1"></i>
                        Proyek: <span class="font-extrabold text-amber-900">{{ $item->proyek->namaproyek ?? 'Proyek Telah Dihapus' }}</span>
                    </span>

                    {{-- BADGE PEMBEDA STATUS (Sudah / Belum Dibalas) --}}
                    @if($item->balasan)
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 border border-emerald-200 text-emerald-700">
                        <i class="fa-solid fa-check-double mr-0.5"></i> Terjawab
                    </span>
                    @else
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-rose-50 border border-rose-200 text-rose-700 animate-pulse">
                        <i class="fa-solid fa-clock mr-0.5"></i> Butuh Respon
                    </span>
                    @endif
                </div>

                <div class="flex items-start justify-between gap-4 mb-3">
                    <div>
                        <strong class="text-lg text-[#3C2922] font-black block">{{ $item->nama }}</strong>
                        <span class="text-xs text-gray-400 font-medium flex items-center gap-1 mt-0.5">
                            <i class="fa-regular fa-envelope"></i> {{ $item->email }}
                        </span>
                    </div>
                    <span class="text-xs font-bold bg-gray-50 border text-gray-400 px-2.5 py-1 rounded-lg shadow-sm whitespace-nowrap">
                        <i class="fa-regular fa-calendar-days mr-1"></i> {{ $item->created_at->format('d M Y') }}
                    </span>
                </div>

                <div class="bg-gray-50/70 p-4 rounded-xl border border-gray-100/70 my-3">
                    <p class="text-gray-700 italic text-sm leading-relaxed">
                        <i class="fa-solid fa-quote-left text-[#C8A165]/40 text-lg mr-1"></i>
                        {{ $item->isi }}
                    </p>
                </div>

                <div class="mt-4">
                    @if ($item->balasan)
                    <div class="bg-[#F7F3EE]/60 border border-[#3C2922]/10 p-4 rounded-xl relative">
                        <span class="text-xs font-extrabold text-[#3C2922] tracking-wider uppercase block mb-1">
                            <i class="fa-solid fa-reply-all text-[#C8A165] mr-1"></i> Balasan Admin:
                        </span>
                        <p class="text-sm text-gray-600 font-medium">{{ $item->balasan->balasan }}</p>
                    </div>
                    @else
                    <div class="bg-rose-50/50 border border-rose-100 p-3 rounded-xl flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                        <p class="text-xs text-rose-600 font-bold">Belum ada respon tindakan balik dari admin</p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-50 flex items-center justify-between gap-3 text-xs font-bold">
                <a href="{{ route('komen.balas', $item->komen_id) }}"
                    class="inline-flex items-center gap-1 px-4 py-2 bg-[#3C2922] hover:bg-[#C8A165] text-[#F7F3EE] hover:text-[#3C2922] rounded-xl shadow-sm transition duration-200">
                    <i class="fa-regular fa-comment-dots"></i>
                    {{ $item->balasan ? 'Edit Tanggapan' : 'Berikan Balasan' }}
                </a>

                <form action="{{ route('komen.destroy', $item->komen_id) }}"
                    method="POST"
                    class="inline-block"
                    onsubmit="return confirm('Yakin ingin menghapus komentar berharga ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="px-3 py-2 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-xl transition duration-200 flex items-center gap-1">
                        <i class="fa-regular fa-trash-can"></i> Hapus
                    </button>
                </form>
            </div>

        </div>
        @empty
        <div class="col-span-1 lg:col-span-2 bg-white rounded-2xl border border-dashed border-gray-200 p-12 text-center text-gray-400 shadow-sm">
            <i class="fa-solid fa-comments text-5xl text-gray-200 mb-3 block"></i>
            <span class="text-sm font-semibold">Belum ada komentar atau ulasan dari pengguna.</span>
        </div>
        @endforelse

    </div>
</div>
@endsection