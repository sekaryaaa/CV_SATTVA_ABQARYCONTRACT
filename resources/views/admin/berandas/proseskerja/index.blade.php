@extends('layouts.admin')

@section('title', 'Beranda Proses Kerja Perusahaan - CV SATTVA')

@section('content')

{{-- =========================================================
    HEADER
========================================================= --}}
<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="text-3xl font-extrabold text-[#3C2922] tracking-wide">
            Beranda Proses Kerja Perusahaan
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Kelola daftar proses kerja yang ditampilkan pada halaman Beranda Klien
        </p>
    </div>

    <a href="{{ route('admin.berandas.proseskerja.create') }}"
        class="px-5 py-2.5 bg-[#3C2922] text-white font-bold rounded-md shadow-sm
               hover:bg-[#C8A165] hover:text-[#3C2922] transition duration-200
               flex items-center gap-2">

        <i class="fa-solid fa-plus text-sm"></i>
        Tambah Proses Kerja
    </a>
</div>


{{-- =========================================================
    TABEL PROSES KERJA
========================================================= --}}
<div class="bg-white rounded-lg border border-gray-100 shadow-sm p-6 overflow-hidden">

    @if($proseskerja->isEmpty())

    {{-- DATA KOSONG --}}
    <div class="text-center py-12 text-gray-400">

        <div class="text-5xl mb-3">
            <i class="fa-regular fa-folder-open"></i>
        </div>

        <p class="font-medium">
            Belum ada proses kerja yang terdaftar
        </p>

        <p class="text-xs mt-1">
            Silakan tambahkan proses kerja terlebih dahulu.
        </p>

    </div>

    @else

    {{-- TABEL --}}
    <div class="overflow-x-auto">

        <table class="min-w-full divide-y divide-gray-100">

            <thead>
                <tr class="text-left text-xs font-bold uppercase tracking-wider
                               text-gray-400 bg-gray-50">

                    <th class="px-4 py-3 rounded-l-md">
                        No
                    </th>

                    <th class="px-4 py-3">
                        Nomor Step
                    </th>

                    <th class="px-4 py-3">
                        Judul
                    </th>

                    <th class="px-4 py-3">
                        Deskripsi
                    </th>

                    <th class="px-4 py-3 text-center rounded-r-md">
                        Aksi
                    </th>

                </tr>
            </thead>

            <tbody class="divide-y divide-gray-50 text-sm font-medium text-gray-700">

                @foreach ($proseskerja as $index => $item)

                <tr class="hover:bg-gray-50/80 transition">

                    {{-- NO --}}
                    <td class="px-4 py-4 text-gray-400">
                        {{ $index + 1 }}
                    </td>


                    {{-- NOMOR STEP --}}
                    <td class="px-4 py-4 font-bold text-[#3C2922] whitespace-nowrap">
                        {{ $item->nomor_step }}
                    </td>


                    {{-- JUDUL --}}
                    <td class="px-4 py-4 text-gray-600 max-w-xs">
                        <div class="truncate">
                            {{ $item->judul }}
                        </div>
                    </td>


                    {{-- DESKRIPSI --}}
                    <td class="px-4 py-4 text-gray-500 max-w-md">
                        <div class="truncate">
                            {{ $item->deskripsi }}
                        </div>
                    </td>


                    {{-- AKSI --}}
                    <td class="px-4 py-4 text-center whitespace-nowrap">

                        <div class="flex items-center justify-center gap-2">

                            {{-- DETAIL --}}
                            <button type="button"
                                onclick='openDetailModal(@json($item))'
                                class="px-2.5 py-1.5 bg-emerald-50 text-emerald-600
                                           hover:bg-emerald-600 hover:text-white
                                           rounded-md text-xs font-bold transition
                                           flex items-center gap-1">

                                <i class="fa-solid fa-eye text-[10px]"></i>
                                Detail

                            </button>


                            {{-- EDIT --}}
                            <a href="{{ route('admin.berandas.proseskerja.edit', $item->id) }}"
                                class="px-2.5 py-1.5 bg-blue-50 text-blue-600
                                           hover:bg-blue-600 hover:text-white
                                           rounded-md text-xs font-bold transition
                                           flex items-center gap-1">

                                <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                Edit

                            </a>


                            {{-- HAPUS --}}
                            <form
                                action="{{ route('admin.berandas.proseskerja.destroy', $item->id) }}"
                                method="POST"
                                class="inline-block"
                                onsubmit="return confirm('Yakin ingin menghapus proses kerja ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="px-2.5 py-1.5 bg-rose-50 text-rose-600
                                               hover:bg-rose-600 hover:text-white
                                               rounded-md text-xs font-bold transition
                                               flex items-center gap-1">

                                    <i class="fa-solid fa-trash-can text-[10px]"></i>
                                    Hapus

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    @endif

</div>



{{-- =========================================================
    MODAL DETAIL
========================================================= --}}
<div id="detailModal"
    class="fixed inset-0 z-50 hidden overflow-y-auto
           bg-black/50 backdrop-blur-sm
           flex items-center justify-center p-4">

    <div id="modalContent"
        class="bg-white w-full max-w-xl rounded-xl shadow-xl
               overflow-hidden transform transition-all duration-300
               scale-95 opacity-0">


        {{-- HEADER MODAL --}}
        <div class="px-6 py-4 bg-[#3C2922] text-white
                    flex justify-between items-center">

            <div>

                <p class="text-[10px] uppercase tracking-widest text-[#C8A165]">
                    Proses Kerja
                </p>

                <h3 class="font-bold text-lg">
                    Detail Proses Kerja
                </h3>

            </div>


            <button type="button"
                onclick="closeDetailModal()"
                class="text-white/70 hover:text-white
                       text-2xl font-bold transition">

                &times;

            </button>

        </div>



        {{-- ISI MODAL --}}
        <div class="p-6 space-y-5 max-h-[75vh] overflow-y-auto">


            {{-- NOMOR STEP --}}
            <div>

                <label class="block text-[10px] font-bold
                              uppercase tracking-wider
                              text-gray-400 mb-2">

                    Nomor Step

                </label>

                <div id="detailNomorStep"
                    class="bg-gray-50 border border-gray-100
                           rounded-lg p-3
                           text-[#3C2922] font-bold text-sm">

                </div>

            </div>



            {{-- JUDUL --}}
            <div>

                <label class="block text-[10px] font-bold
                              uppercase tracking-wider
                              text-gray-400 mb-2">

                    Judul

                </label>

                <div id="detailJudul"
                    class="bg-gray-50 border border-gray-100
                           rounded-lg p-3
                           text-[#3C2922] font-semibold text-sm">

                </div>

            </div>



            {{-- DESKRIPSI --}}
            <div>

                <label class="block text-[10px] font-bold
                              uppercase tracking-wider
                              text-gray-400 mb-2">

                    Deskripsi

                </label>

                <div id="detailDeskripsi"
                    class="bg-gray-50 border border-gray-100
                           rounded-lg p-3
                           text-gray-600 text-sm
                           leading-relaxed whitespace-pre-line">

                </div>

            </div>

        </div>



        {{-- FOOTER MODAL --}}
        <div class="px-6 py-3 bg-gray-50
                    flex justify-end">

            <button type="button"
                onclick="closeDetailModal()"
                class="px-5 py-2 bg-gray-600 text-white
                       rounded-md text-xs font-semibold
                       hover:bg-gray-700 transition">

                Tutup

            </button>

        </div>

    </div>

</div>

@endsection



{{-- =========================================================
    SCRIPT
========================================================= --}}
@push('scripts')

<script>
    /* =========================================================
       BUKA MODAL DETAIL
    ========================================================= */

    function openDetailModal(item) {

        // Isi data sesuai field database
        document.getElementById('detailNomorStep').innerText =
            item.nomor_step ?? '-';

        document.getElementById('detailJudul').innerText =
            item.judul ?? '-';

        document.getElementById('detailDeskripsi').innerText =
            item.deskripsi ?? '-';


        // Tampilkan modal
        const modal = document.getElementById('detailModal');
        const content = document.getElementById('modalContent');

        modal.classList.remove('hidden');

        document.body.classList.add('overflow-hidden');


        // Animasi
        setTimeout(function() {

            content.classList.remove(
                'scale-95',
                'opacity-0'
            );

            content.classList.add(
                'scale-100',
                'opacity-100'
            );

        }, 50);

    }



    /* =========================================================
       TUTUP MODAL DETAIL
    ========================================================= */

    function closeDetailModal() {

        const modal = document.getElementById('detailModal');
        const content = document.getElementById('modalContent');


        // Animasi keluar
        content.classList.remove(
            'scale-100',
            'opacity-100'
        );

        content.classList.add(
            'scale-95',
            'opacity-0'
        );


        document.body.classList.remove('overflow-hidden');


        // Sembunyikan setelah animasi
        setTimeout(function() {

            modal.classList.add('hidden');

        }, 200);

    }



    /* =========================================================
       KLIK AREA GELAP = TUTUP MODAL
    ========================================================= */

    document.getElementById('detailModal').addEventListener(
        'click',
        function(event) {

            if (event.target === this) {

                closeDetailModal();

            }

        }
    );



    /* =========================================================
       TOMBOL ESC = TUTUP MODAL
    ========================================================= */

    document.addEventListener(
        'keydown',
        function(event) {

            if (event.key === 'Escape') {

                const modal =
                    document.getElementById('detailModal');

                if (!modal.classList.contains('hidden')) {

                    closeDetailModal();

                }

            }

        }
    );
</script>

@endpush