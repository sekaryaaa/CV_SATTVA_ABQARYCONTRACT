@extends('layouts.admin')

@section('title', 'Daftar Perusahaan - CV SATTVA')

@section('content')

{{-- =========================================================
    HEADER
========================================================== --}}
<div class="flex items-center justify-between mb-8">

    <div>
        <h2 class="text-3xl font-extrabold text-[#3C2922] tracking-wide">
            Daftar Perusahaan
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Kelola data profil utama dan visi misi perusahaan.
        </p>
    </div>

    {{-- TOMBOL TAMBAH HANYA JIKA BELUM ADA DATA --}}
    @if($perusahaan->isEmpty())

    <a
        href="{{ route('admin.tentang.perusahaan.create') }}"
        class="px-5 py-2.5 bg-[#3C2922] text-white font-bold rounded-md shadow-sm hover:bg-[#C8A165] hover:text-[#3C2922] transition duration-200 flex items-center gap-2">

        <i class="fa-solid fa-plus text-sm"></i>

        Tambah Perusahaan

    </a>

    @endif

</div>


{{-- =========================================================
    DATA PERUSAHAAN
========================================================== --}}
<div class="bg-white rounded-lg border border-gray-100 shadow-sm p-6 overflow-hidden">

    @if($perusahaan->isEmpty())

    {{-- =================================================
            BELUM ADA DATA
        ================================================== --}}
    <div class="text-center py-16 text-gray-400">

        <div class="text-5xl mb-4">
            <i class="fa-regular fa-folder-open"></i>
        </div>

        <p class="font-medium text-gray-500">
            Belum ada data perusahaan terdaftar
        </p>

        <p class="text-xs mt-1 text-gray-400">
            Silakan tambahkan data profil perusahaan.
        </p>

        <a
            href="{{ route('admin.tentang.perusahaan.create') }}"
            class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 bg-[#3C2922] text-white rounded-md text-xs font-bold hover:bg-[#C8A165] hover:text-[#3C2922] transition">

            <i class="fa-solid fa-plus"></i>

            Tambah Perusahaan

        </a>

    </div>

    @else

    {{-- =================================================
            DATA SINGLE PERUSAHAAN
        ================================================== --}}
    <div class="overflow-x-auto">

        <table class="w-full divide-y divide-gray-100">

            <thead>

                <tr class="text-left text-xs font-bold uppercase tracking-wider text-gray-400 bg-gray-50">

                    <th class="px-4 py-3">
                        Gambar Sejarah
                    </th>

                    <th class="px-4 py-3">
                        Gambar Logo
                    </th>

                    <th class="px-4 py-3">
                        Visi & Misi
                    </th>

                    <th class="px-4 py-3">
                        Sejarah
                    </th>

                    <th class="px-4 py-3">
                        Layanan
                    </th>

                    <th class="px-4 py-3">
                        Aksi
                    </th>

                </tr>

            </thead>


            <tbody class="divide-y divide-gray-50 text-sm font-medium text-gray-700">

                @foreach ($perusahaan as $item)

                <tr class="hover:bg-gray-50/80 transition">

                    {{-- =================================================
                                FOTO SEJARAH
                            ================================================== --}}
                    <td class="px-4 py-5 align-middle">

                        @if ($item->foto_sejarah)

                        <img
                            src="{{ asset('storage/' . $item->foto_sejarah) }}"
                            class="w-24 h-20 object-cover rounded-md border border-gray-100 shadow-sm"
                            alt="Foto Sejarah">

                        @else

                        <span class="text-gray-400 italic text-xs">
                            Tidak ada gambar
                        </span>

                        @endif

                    </td>


                    {{-- =================================================
                                LOGO
                            ================================================== --}}
                    <td class="px-4 py-5 align-middle">

                        @if ($item->foto_logo)

                        <img
                            src="{{ asset('storage/' . $item->foto_logo) }}"
                            class="w-24 h-20 object-contain rounded-md border border-gray-100 bg-white p-2 shadow-sm"
                            alt="Logo Perusahaan">

                        @else

                        <span class="text-gray-400 italic text-xs">
                            Tidak ada gambar
                        </span>

                        @endif

                    </td>


                    {{-- =================================================
                                VISI MISI
                            ================================================== --}}
                    <td class="px-4 py-5 align-middle">

                        <div class="text-xs text-gray-600 max-w-[220px]">
                            {{ $item->visimisi ?: '-' }}
                        </div>

                    </td>


                    {{-- =================================================
                                SEJARAH
                            ================================================== --}}
                    <td class="px-4 py-5 align-middle">

                        <div class="text-xs text-gray-600 max-w-[220px]">
                            {{ $item->sejarah ?: '-' }}
                        </div>

                    </td>


                    {{-- =================================================
                                LAYANAN
                            ================================================== --}}
                    <td class="px-4 py-5 align-middle">

                        <div class="text-xs text-gray-600 max-w-[220px]">

                            @if(is_array($item->layanan) || is_object($item->layanan))

                            {{ implode(', ', array_filter(
                                            collect($item->layanan)
                                                ->pluck('judul')
                                                ->toArray()
                                        )) }}

                            @elseif($item->layanan)

                            {{ $item->layanan }}

                            @else

                            -

                            @endif

                        </div>

                    </td>


                    {{-- =================================================
                                AKSI
                            ================================================== --}}
                    <td class="px-4 py-5 align-middle">

                        <div class="flex items-center justify-center gap-2">

                            {{-- DETAIL --}}
                            <button
                                type="button"
                                onclick='openDetailModal(@json($item))'
                                class="inline-flex items-center justify-center gap-1.5 min-w-[76px] px-3 py-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-md text-xs font-semibold transition">

                                <i class="fa-solid fa-eye text-[10px]"></i>

                                Detail

                            </button>


                            {{-- EDIT --}}
                            <a
                                href="{{ route('admin.tentang.perusahaan.edit', $item->id) }}"
                                class="inline-flex items-center justify-center gap-1.5 min-w-[64px] px-3 py-2 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-md text-xs font-semibold transition">

                                <i class="fa-solid fa-pen-to-square text-[10px]"></i>

                                Edit

                            </a>


                            {{-- HAPUS --}}
                            <form
                                action="{{ route('admin.tentang.perusahaan.destroy', $item->id) }}"
                                method="POST"
                                class="inline-block"
                                onsubmit="return confirm('Yakin ingin menghapus profil perusahaan ini?')">

                                @csrf

                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center gap-1.5 min-w-[70px] px-3 py-2 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-md text-xs font-semibold transition">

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
    MODAL DETAIL PERUSAHAAN
========================================================== --}}
<div
    id="detailModal"
    class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">

    <div
        id="modalContent"
        class="bg-white w-full max-w-2xl rounded-xl shadow-xl border overflow-hidden transform transition-all duration-300 scale-95 opacity-0">


        {{-- =================================================
            HEADER MODAL
        ================================================== --}}
        <div
            class="px-6 py-4 bg-[#3C2922] text-white flex justify-between items-center rounded-t-xl">

            <h3 class="font-bold text-lg">
                Detail Informasi Perusahaan
            </h3>

            <button
                type="button"
                onclick="closeDetailModal()"
                class="text-white/70 hover:text-white text-2xl font-bold">

                &times;

            </button>

        </div>


        {{-- =================================================
            CONTENT MODAL
        ================================================== --}}
        <div
            class="p-6 space-y-5 max-h-[75vh] overflow-y-auto text-sm text-gray-700">


            {{-- =================================================
                FOTO SEJARAH
            ================================================== --}}
            <div>

                <strong
                    class="text-[#3C2922] text-xs font-bold uppercase tracking-wider block mb-2">

                    Foto Sejarah

                </strong>

                <div
                    id="detailFotoSejarahContainer"
                    class="bg-gray-50 border border-gray-100 rounded-lg p-3">

                    <img
                        id="detailFotoSejarah"
                        src=""
                        class="w-full max-h-72 object-cover rounded-md border border-gray-200"
                        alt="Foto Sejarah">

                </div>

            </div>


            {{-- =================================================
                LOGO PERUSAHAAN
            ================================================== --}}
            <div>

                <strong
                    class="text-[#3C2922] text-xs font-bold uppercase tracking-wider block mb-2">

                    Logo Perusahaan

                </strong>

                <div
                    id="detailFotoLogoContainer"
                    class="bg-gray-50 border border-gray-100 rounded-lg p-3">

                    <img
                        id="detailFotoLogo"
                        src=""
                        class="w-full max-h-64 object-contain rounded-md border border-gray-200 bg-white"
                        alt="Logo Perusahaan">

                </div>

            </div>


            {{-- =================================================
                VISI & MISI
            ================================================== --}}
            <div>

                <strong
                    class="text-[#3C2922] text-xs font-bold uppercase tracking-wider block">

                    Visi & Misi

                </strong>

                <div
                    id="detailVisiMisi"
                    class="text-gray-600 mt-2 whitespace-pre-line bg-gray-50 p-4 rounded-md border border-gray-100 text-xs leading-relaxed">

                </div>

            </div>


            {{-- =================================================
                SEJARAH
            ================================================== --}}
            <div>

                <strong
                    class="text-[#3C2922] text-xs font-bold uppercase tracking-wider block">

                    Sejarah Perusahaan

                </strong>

                <div
                    id="detailSejarah"
                    class="text-gray-600 mt-2 whitespace-pre-line bg-gray-50 p-4 rounded-md border border-gray-100 text-xs leading-relaxed">

                </div>

            </div>


            {{-- =================================================
                LAYANAN
            ================================================== --}}
            <div>

                <strong
                    class="text-[#3C2922] text-xs font-bold uppercase tracking-wider block">

                    Layanan

                </strong>

                <div
                    id="detailLayanan"
                    class="text-gray-600 mt-2 whitespace-pre-line bg-gray-50 p-4 rounded-md border border-gray-100 text-xs leading-relaxed">

                </div>

            </div>


            {{-- =================================================
                MAKNA LOGO
            ================================================== --}}
            <div>

                <strong
                    class="text-[#3C2922] text-xs font-bold uppercase tracking-wider block">

                    Makna Logo

                </strong>

                <div
                    id="detailMaknaLogo"
                    class="text-gray-600 mt-2 whitespace-pre-line bg-gray-50 p-4 rounded-md border border-gray-100 text-xs leading-relaxed">

                </div>

            </div>


        </div>


        {{-- =================================================
            FOOTER MODAL
        ================================================== --}}
        <div
            class="px-6 py-3 bg-gray-50 flex justify-end rounded-b-xl">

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
       OPEN DETAIL MODAL
    ========================================================== */

    function openDetailModal(item) {

        const storageUrl = "{{ asset('storage') }}/";


        /* =====================================================
           VISI & MISI
        ====================================================== */

        document.getElementById('detailVisiMisi').innerText =
            item.visimisi || '-';


        /* =====================================================
           SEJARAH
        ====================================================== */

        document.getElementById('detailSejarah').innerText =
            item.sejarah || '-';


        /* =====================================================
           MAKNA LOGO
        ====================================================== */

        document.getElementById('detailMaknaLogo').innerText =
            item.maknalogo || '-';


        /* =====================================================
           LAYANAN
        ====================================================== */

        const detailLayananDiv =
            document.getElementById('detailLayanan');


        if (item.layanan) {

            try {

                let layananData =
                    typeof item.layanan === 'string' ?
                    JSON.parse(item.layanan) :
                    item.layanan;


                if (
                    Array.isArray(layananData) ||
                    typeof layananData === 'object'
                ) {

                    let htmlList =
                        '<ul class="list-decimal pl-4 space-y-2">';


                    Object.values(layananData).forEach(function(val) {

                        if (
                            typeof val === 'object' &&
                            val !== null
                        ) {

                            htmlList += `
                                <li>
                                    <strong>${val.judul || ''}</strong>
                                    ${val.deskripsi ? ': ' + val.deskripsi : ''}
                                </li>
                            `;

                        } else {

                            htmlList += `
                                <li>
                                    ${val}
                                </li>
                            `;

                        }

                    });


                    htmlList += '</ul>';

                    detailLayananDiv.innerHTML =
                        htmlList;

                } else {

                    detailLayananDiv.innerText =
                        item.layanan;

                }

            } catch (e) {

                detailLayananDiv.innerText =
                    item.layanan;

            }

        } else {

            detailLayananDiv.innerText =
                '-';

        }


        /* =====================================================
           FOTO SEJARAH
        ====================================================== */

        const imgSejarah =
            document.getElementById('detailFotoSejarah');

        const sejarahContainer =
            document.getElementById('detailFotoSejarahContainer');


        if (item.foto_sejarah) {

            imgSejarah.src =
                storageUrl + item.foto_sejarah;

            sejarahContainer.style.display =
                'block';

        } else {

            imgSejarah.removeAttribute('src');

            sejarahContainer.style.display =
                'none';

        }


        /* =====================================================
           LOGO PERUSAHAAN
        ====================================================== */

        const imgLogo =
            document.getElementById('detailFotoLogo');

        const logoContainer =
            document.getElementById('detailFotoLogoContainer');


        if (item.foto_logo) {

            imgLogo.src =
                storageUrl + item.foto_logo;

            logoContainer.style.display =
                'block';

        } else {

            imgLogo.removeAttribute('src');

            logoContainer.style.display =
                'none';

        }


        /* =====================================================
           BUKA MODAL
        ====================================================== */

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
       CLOSE DETAIL MODAL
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
       KLIK DI LUAR MODAL
    ========================================================== */

    document.getElementById('detailModal')
        .addEventListener('click', function(event) {

            if (event.target === this) {

                closeDetailModal();

            }

        });
</script>

@endpush