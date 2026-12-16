@extends('layouts.admin')

@section('title', 'Manajemen Kontak - CV SATTVA')

@section('content')

{{-- =========================================================
    HEADER
========================================================== --}}
<div class="flex items-center justify-between mb-8">

    <div>
        <h2 class="text-3xl font-extrabold text-[#3C2922] tracking-wide">
            Manajemen Kontak
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Kelola data alamat kantor, kontak WhatsApp, email, dan koordinat lokasi Google Maps.
        </p>
    </div>

    {{-- TOMBOL TAMBAH HANYA JIKA BELUM ADA DATA --}}
    @if($kontak->isEmpty())

    <a
        href="{{ route('kontak.create') }}"
        class="px-5 py-2.5 bg-[#3C2922] text-white font-bold rounded-md shadow-sm hover:bg-[#C8A165] hover:text-[#3C2922] transition duration-200 flex items-center gap-2">

        <i class="fa-solid fa-plus text-sm"></i>

        Tambah Kontak

    </a>

    @endif

</div>


{{-- =========================================================
    DATA KONTAK
========================================================== --}}
<div class="bg-white rounded-lg border border-gray-100 shadow-sm p-6 overflow-hidden">

    @if($kontak->isEmpty())

    {{-- =====================================================
            BELUM ADA DATA
        ====================================================== --}}
    <div class="text-center py-16 text-gray-400">

        <div class="text-5xl mb-4">
            <i class="fa-regular fa-folder-open"></i>
        </div>

        <p class="font-medium text-gray-500">
            Belum ada data kontak terdaftar
        </p>

        <p class="text-xs mt-1 text-gray-400">
            Silakan tambahkan data kontak perusahaan.
        </p>

        <a
            href="{{ route('kontak.create') }}"
            class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 bg-[#3C2922] text-white rounded-md text-xs font-bold hover:bg-[#C8A165] hover:text-[#3C2922] transition">

            <i class="fa-solid fa-plus"></i>

            Tambah Kontak

        </a>

    </div>

    @else

    {{-- =====================================================
            DATA SINGLE KONTAK
        ====================================================== --}}
    <div class="overflow-x-auto">

        <table class="w-full divide-y divide-gray-100">

            <thead>

                <tr class="text-left text-xs font-bold uppercase tracking-wider text-gray-400 bg-gray-50">

                    <th class="px-4 py-3">
                        Nama Kantor / Cabang
                    </th>

                    <th class="px-4 py-3">
                        Email & Telepon
                    </th>

                    <th class="px-4 py-3">
                        Link WA
                    </th>

                    <th class="px-4 py-3">
                        Foto Kantor
                    </th>

                    <th class="px-4 py-3 text-center">
                        Aksi
                    </th>

                </tr>

            </thead>


            <tbody class="divide-y divide-gray-50 text-sm font-medium text-gray-700">

                @foreach ($kontak as $item)

                <tr class="hover:bg-gray-50/80 transition">

                    {{-- =================================================
                                NAMA KANTOR
                            ================================================== --}}
                    <td class="px-4 py-5 align-middle">

                        <div class="font-bold text-[#3C2922]">
                            {{ $item->kantor }}
                        </div>

                    </td>


                    {{-- =================================================
                                EMAIL & TELEPON
                            ================================================== --}}
                    <td class="px-4 py-5 align-middle text-xs text-gray-500">

                        <div class="flex items-center gap-1.5">

                            <i class="fa-regular fa-envelope text-[10px]"></i>

                            <span>
                                {{ $item->email ?: '-' }}
                            </span>

                        </div>

                        <div class="flex items-center gap-1.5 mt-1">

                            <i class="fa-solid fa-phone text-[10px]"></i>

                            <span>
                                {{ $item->notelepon ?: '-' }}
                            </span>

                        </div>

                    </td>


                    {{-- =================================================
                                WHATSAPP
                            ================================================== --}}
                    <td class="px-4 py-5 align-middle text-xs font-semibold text-gray-600">

                        @if($item->linkwa)

                        <a
                            href="https://wa.me/{{ $item->linkwa }}"
                            target="_blank"
                            class="text-emerald-600 hover:underline inline-flex items-center gap-1">

                            <i class="fa-brands fa-whatsapp text-emerald-500"></i>

                            {{ $item->linkwa }}

                        </a>

                        @else

                        <span class="text-gray-400 italic">
                            Tidak ada
                        </span>

                        @endif

                    </td>


                    {{-- =================================================
                                FOTO KANTOR
                            ================================================== --}}
                    <td class="px-4 py-5 align-middle">

                        @if ($item->foto)

                        <img
                            src="{{ asset('storage/' . $item->foto) }}"
                            class="w-20 h-12 object-cover rounded-md border border-gray-200 shadow-sm"
                            alt="Foto {{ $item->kantor }}">

                        @else

                        <span class="text-gray-400 italic text-xs">
                            Tidak ada
                        </span>

                        @endif

                    </td>


                    {{-- =================================================
                                AKSI
                            ================================================== --}}
                    <td class="px-4 py-5 align-middle text-center whitespace-nowrap">

                        <div class="flex items-center justify-center gap-2">

                            {{-- DETAIL --}}
                            <button
                                type="button"
                                onclick="openDetailModal({{ json_encode($item) }})"
                                class="px-2.5 py-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-md text-xs font-bold transition flex items-center gap-1">

                                <i class="fa-solid fa-eye text-[10px]"></i>

                                Detail

                            </button>


                            {{-- EDIT --}}
                            <a
                                href="{{ route('kontak.edit', $item->id) }}"
                                class="px-2.5 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-md text-xs font-bold transition flex items-center gap-1">

                                <i class="fa-solid fa-pen-to-square text-[10px]"></i>

                                Edit

                            </a>


                            {{-- HAPUS --}}
                            <form
                                action="{{ route('kontak.destroy', $item->id) }}"
                                method="POST"
                                class="inline-block"
                                onsubmit="return confirm('Yakin ingin menghapus data kontak kantor ini?')">

                                @csrf

                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="px-2.5 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-md text-xs font-bold transition flex items-center gap-1">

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
    MODAL DETAIL KONTAK
========================================================== --}}
<div
    id="detailModal"
    class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">

    <div
        class="bg-white w-full max-w-2xl rounded-lg shadow-xl border overflow-hidden transform transition-all duration-300 scale-95 opacity-0"
        id="modalContent">


        {{-- =================================================
            MODAL HEADER
        ================================================== --}}
        <div
            class="px-6 py-4 bg-[#3C2922] text-white flex justify-between items-center rounded-t-lg">

            <h3 class="font-bold text-lg">
                Detail Informasi Kontak
            </h3>

            <button
                type="button"
                onclick="closeDetailModal()"
                class="text-white/70 hover:text-white text-xl font-bold">

                &times;

            </button>

        </div>


        {{-- =================================================
            MODAL CONTENT
        ================================================== --}}
        <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto text-sm text-gray-700">


            {{-- FOTO KANTOR & QR CODE --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">


                {{-- FOTO KANTOR --}}
                <div
                    class="border border-gray-100 p-2 bg-gray-50 rounded-lg flex flex-col items-center">

                    <span class="text-xs font-bold text-gray-400 block mb-2">
                        FOTO KANTOR
                    </span>

                    <img
                        id="detailFoto"
                        src=""
                        class="w-full h-36 object-cover rounded-md border border-gray-200 shadow-sm"
                        alt="Foto Kantor">

                </div>


                {{-- QR CODE WHATSAPP --}}
                <div
                    class="border border-gray-100 p-2 bg-gray-50 rounded-lg flex flex-col items-center">

                    <span class="text-xs font-bold text-gray-400 block mb-2">
                        QR CODE WHATSAPP
                    </span>

                    <img
                        id="detailFotoQr"
                        src=""
                        class="w-36 h-36 object-cover rounded-md border border-gray-200 shadow-sm"
                        alt="QR Code WhatsApp">

                </div>

            </div>


            {{-- INFORMASI KONTAK --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs pt-2">


                {{-- KANTOR --}}
                <div>

                    <strong>
                        Nama Kantor / Cabang:
                    </strong>

                    <span
                        id="detailKantor"
                        class="text-gray-500 block mt-0.5">
                    </span>

                </div>


                {{-- EMAIL --}}
                <div>

                    <strong>
                        Email:
                    </strong>

                    <span
                        id="detailEmail"
                        class="text-gray-500 block mt-0.5">
                    </span>

                </div>


                {{-- TELEPON --}}
                <div>

                    <strong>
                        No. Telepon:
                    </strong>

                    <span
                        id="detailPhone"
                        class="text-gray-500 block mt-0.5">
                    </span>

                </div>


                {{-- WHATSAPP --}}
                <div>

                    <strong>
                        Link WhatsApp:
                    </strong>

                    <span
                        id="detailWa"
                        class="text-gray-500 block mt-0.5">
                    </span>

                </div>

            </div>


            <hr class="border-gray-100">


            {{-- GOOGLE MAPS --}}
            <div>

                <strong
                    class="text-[#3C2922] text-xs font-bold uppercase tracking-wider block">

                    Google Maps Link / Iframe

                </strong>

                <div
                    id="detailMapsContainer"
                    class="mt-2 bg-gray-50 p-3 rounded-md border border-gray-100 text-xs">

                    <a
                        href=""
                        id="detailMapsLink"
                        target="_blank"
                        class="text-blue-600 hover:underline flex items-center gap-1">

                        <i class="fa-solid fa-map-location-dot"></i>

                        Buka Google Maps

                    </a>

                </div>

            </div>

        </div>


        {{-- =================================================
            MODAL FOOTER
        ================================================== --}}
        <div
            class="px-6 py-3 bg-gray-50 flex justify-end rounded-b-lg">

            <button
                type="button"
                onclick="closeDetailModal()"
                class="px-4 py-2 bg-gray-600 text-white rounded-md text-xs hover:bg-gray-700 transition">

                Tutup

            </button>

        </div>

    </div>

</div>


@endsection


{{-- =========================================================
    JAVASCRIPT
========================================================== --}}
@push('scripts')

<script>
    /* =========================================================
       DETAIL MODAL
    ========================================================== */

    function openDetailModal(item) {

        /* ---------------------------------------------
           DATA TEKS
        --------------------------------------------- */

        document.getElementById('detailKantor').innerText =
            item.kantor || '-';

        document.getElementById('detailEmail').innerText =
            item.email || '-';

        document.getElementById('detailPhone').innerText =
            item.notelepon || '-';

        document.getElementById('detailWa').innerText =
            item.linkwa || '-';


        /* ---------------------------------------------
           STORAGE URL
        --------------------------------------------- */

        const storageUrl = "{{ asset('storage') }}/";


        /* ---------------------------------------------
           FOTO KANTOR
        --------------------------------------------- */

        const imgFoto =
            document.getElementById('detailFoto');

        const fotoContainer =
            imgFoto.closest('div');


        if (item.foto) {

            imgFoto.src =
                storageUrl + item.foto;

            fotoContainer.style.display =
                'flex';

        } else {

            imgFoto.removeAttribute('src');

            fotoContainer.style.display =
                'none';

        }


        /* ---------------------------------------------
           QR CODE WHATSAPP
        --------------------------------------------- */

        const imgFotoQr =
            document.getElementById('detailFotoQr');

        const qrContainer =
            imgFotoQr.closest('div');


        if (item.fotoqr) {

            imgFotoQr.src =
                storageUrl + item.fotoqr;

            qrContainer.style.display =
                'flex';

        } else {

            imgFotoQr.removeAttribute('src');

            qrContainer.style.display =
                'none';

        }


        /* ---------------------------------------------
           GOOGLE MAPS
        --------------------------------------------- */

        const mapsLink =
            document.getElementById('detailMapsLink');


        if (item.linkmaps) {

            mapsLink.href =
                item.linkmaps;

            mapsLink.style.display =
                'inline-flex';

        } else {

            mapsLink.removeAttribute('href');

            mapsLink.style.display =
                'none';

        }


        /* ---------------------------------------------
           BUKA MODAL
        --------------------------------------------- */

        document.body.classList.add(
            'overflow-hidden'
        );

        const modal =
            document.getElementById('detailModal');

        modal.classList.remove(
            'hidden'
        );


        setTimeout(() => {

            modal.firstElementChild.classList.remove(
                'scale-95',
                'opacity-0'
            );

            modal.firstElementChild.classList.add(
                'scale-100',
                'opacity-100'
            );

        }, 50);

    }


    /* =========================================================
       TUTUP MODAL
    ========================================================== */

    function closeDetailModal() {

        const modal =
            document.getElementById('detailModal');


        if (modal.firstElementChild) {

            modal.firstElementChild.classList.remove(
                'scale-100',
                'opacity-100'
            );

            modal.firstElementChild.classList.add(
                'scale-95',
                'opacity-0'
            );

        }


        document.body.classList.remove(
            'overflow-hidden'
        );


        setTimeout(() => {

            modal.classList.add(
                'hidden'
            );

        }, 200);

    }


    /* =========================================================
       KLIK DI LUAR MODAL = TUTUP
    ========================================================== */

    document.getElementById('detailModal')
        .addEventListener('click', function(event) {

            if (event.target === this) {

                closeDetailModal();

            }

        });
</script>

@endpush