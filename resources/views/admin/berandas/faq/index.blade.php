@extends('layouts.admin')

@section('title', 'FAQ Beranda - CV SATTVA')

@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="text-3xl font-extrabold text-[#3C2922] tracking-wide">
            FAQ Beranda
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Kelola daftar Tanya Jawab (FAQ) umum di halaman Beranda depan.
        </p>
    </div>

    <a href="{{ route('admin.berandas.faq.create') }}"
        class="px-5 py-2.5 bg-[#3C2922] text-white font-bold rounded-md shadow-sm
               hover:bg-[#C8A165] hover:text-[#3C2922] transition duration-200
               flex items-center gap-2">

        <i class="fa-solid fa-plus text-sm"></i>
        Tambah FAQ Beranda

    </a>
</div>


<div class="bg-white rounded-lg border border-gray-100 shadow-sm p-6 overflow-hidden">

    @if($faqs->isEmpty())

    <div class="text-center py-12 text-gray-400">

        <div class="text-5xl mb-3">
            <i class="fa-regular fa-folder-open"></i>
        </div>

        <p class="font-medium">
            Belum ada FAQ Beranda terdaftar
        </p>

    </div>

    @else

    <div class="overflow-x-auto">

        <table class="min-w-full divide-y divide-gray-100">

            <thead>

                <tr class="text-left text-xs font-bold uppercase tracking-wider
                               text-gray-400 bg-gray-50">

                    <th class="px-4 py-3 rounded-l-md">
                        No
                    </th>

                    <th class="px-4 py-3">
                        Pertanyaan
                    </th>

                    <th class="px-4 py-3">
                        Jawaban
                    </th>

                    <th class="px-4 py-3 text-center rounded-r-md">
                        Aksi
                    </th>

                </tr>

            </thead>


            <tbody class="divide-y divide-gray-50 text-sm font-medium text-gray-700">

                @foreach ($faqs as $index => $item)

                <tr class="hover:bg-gray-50/80 transition">

                    <td class="px-4 py-4 text-gray-400">
                        {{ $index + 1 }}
                    </td>


                    <td class="px-4 py-4 font-bold text-[#3C2922] max-w-sm">
                        <div class="truncate">
                            {{ $item->pertanyaan }}
                        </div>
                    </td>


                    <td class="px-4 py-4 text-gray-500 max-w-md">
                        <div class="truncate">
                            {{ $item->jawaban }}
                        </div>
                    </td>


                    <td class="px-4 py-4 text-center whitespace-nowrap">

                        <div class="flex items-center justify-center gap-2">

                            {{-- DETAIL --}}
                            <button type="button"
                                onclick="openDetailModal({{ json_encode($item) }})"
                                class="px-2.5 py-1.5 bg-emerald-50 text-emerald-600
                                               hover:bg-emerald-600 hover:text-white
                                               rounded-md text-xs font-bold transition
                                               flex items-center gap-1">

                                <i class="fa-solid fa-eye text-[10px]"></i>
                                Detail

                            </button>


                            {{-- EDIT --}}
                            <a href="{{ route('admin.berandas.faq.edit', $item->id) }}"
                                class="px-2.5 py-1.5 bg-blue-50 text-blue-600
                                               hover:bg-blue-600 hover:text-white
                                               rounded-md text-xs font-bold transition
                                               flex items-center gap-1">

                                <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                Edit

                            </a>


                            {{-- HAPUS --}}
                            <form action="{{ route('admin.berandas.faq.destroy', $item->id) }}"
                                method="POST"
                                class="inline-block"
                                onsubmit="return confirm('Yakin ingin menghapus FAQ ini?')">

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
     MODAL DETAIL FAQ
========================================================= --}}

<div id="detailModal"
    class="fixed inset-0 z-50 hidden overflow-y-auto
           bg-black/50 backdrop-blur-sm
           flex items-center justify-center p-4">

    <div id="modalContent"
        class="bg-white w-full max-w-xl rounded-lg shadow-xl
               border overflow-hidden
               transform transition-all duration-300
               scale-95 opacity-0">


        {{-- HEADER MODAL --}}
        <div class="px-6 py-4 bg-[#3C2922] text-white
                    flex justify-between items-center rounded-t-lg">

            <h3 class="font-bold text-lg">
                Detail FAQ Beranda
            </h3>

            <button type="button"
                onclick="closeDetailModal()"
                class="text-white/70 hover:text-white text-xl font-bold">

                &times;

            </button>

        </div>


        {{-- ISI MODAL --}}
        <div class="p-6 space-y-4 max-h-[75vh]
                    overflow-y-auto text-sm text-gray-700">


            {{-- PERTANYAAN --}}
            <div>

                <strong class="text-[#3C2922] text-xs font-bold
                               uppercase tracking-wider block">

                    Pertanyaan

                </strong>

                <div id="detailPertanyaan"
                    class="text-gray-800 font-semibold mt-1
                           bg-gray-50 p-3 rounded-md
                           border border-gray-100 text-xs">

                </div>

            </div>


            {{-- JAWABAN --}}
            <div>

                <strong class="text-[#3C2922] text-xs font-bold
                               uppercase tracking-wider block">

                    Jawaban

                </strong>

                <div id="detailJawaban"
                    class="text-gray-600 mt-1 whitespace-pre-line
                           bg-gray-50 p-3 rounded-md
                           border border-gray-100 text-xs">

                </div>

            </div>


        </div>


        {{-- FOOTER MODAL --}}
        <div class="px-6 py-3 bg-gray-50
                    flex justify-end rounded-b-lg">

            <button type="button"
                onclick="closeDetailModal()"
                class="px-4 py-2 bg-gray-600 text-white
                       rounded-md text-xs
                       hover:bg-gray-700 transition">

                Tutup

            </button>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>
    // =========================================================
    // BUKA MODAL DETAIL
    // =========================================================

    function openDetailModal(item) {

        document.getElementById('detailPertanyaan').innerText =
            item.pertanyaan;

        document.getElementById('detailJawaban').innerText =
            item.jawaban;


        document.body.classList.add('overflow-hidden');


        const modal = document.getElementById('detailModal');
        const content = document.getElementById('modalContent');


        modal.classList.remove('hidden');


        setTimeout(() => {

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


    // =========================================================
    // TUTUP MODAL DETAIL
    // =========================================================

    function closeDetailModal() {

        const modal = document.getElementById('detailModal');
        const content = document.getElementById('modalContent');


        content.classList.remove(
            'scale-100',
            'opacity-100'
        );

        content.classList.add(
            'scale-95',
            'opacity-0'
        );


        document.body.classList.remove('overflow-hidden');


        setTimeout(() => {

            modal.classList.add('hidden');

        }, 200);

    }
</script>

@endpush