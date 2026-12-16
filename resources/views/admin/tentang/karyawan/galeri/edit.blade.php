@extends('layouts.admin')

@section('title', 'Edit Galeri Karyawan - CV SATTVA')

@section('content')

<div class="max-w-4xl mx-auto">

    {{-- =====================================================
         HEADER
    ====================================================== --}}
    <div class="flex items-center justify-between mb-8">

        <div>

            <h2 class="text-2xl font-bold text-[#3C2922]">
                Edit Galeri Karyawan
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Perbarui informasi atau foto galeri karyawan.
            </p>

        </div>


        {{-- KEMBALI --}}
        <a
            href="{{ route('admin.tentang.karyawan.index') }}"
            class="px-5 py-2.5 bg-gray-200 text-gray-700
                   rounded-lg hover:bg-gray-300 transition
                   flex items-center gap-2">

            <i class="fa-solid fa-arrow-left text-sm"></i>

            Kembali

        </a>

    </div>


    {{-- =====================================================
         ERROR VALIDASI
    ====================================================== --}}
    @if ($errors->any())

    <div
        class="mb-6 p-4 bg-red-50
                   border border-red-200 rounded-lg">

        <div class="font-semibold text-red-700 mb-2">
            Terdapat kesalahan:
        </div>

        <ul
            class="list-disc list-inside
                       text-sm text-red-600">

            @foreach ($errors->all() as $error)

            <li>
                {{ $error }}
            </li>

            @endforeach

        </ul>

    </div>

    @endif


    {{-- =====================================================
         FORM
    ====================================================== --}}
    <div
        class="bg-white rounded-xl
               shadow-sm border border-gray-100 p-8">

        <form
            action="{{ route('admin.tentang.karyawan.galeri.update', $galeri->id) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')


            {{-- =================================================
                 JUDUL
            ================================================== --}}
            <div class="mb-6">

                <label
                    for="judul"
                    class="block text-sm font-semibold
                           text-[#3C2922] mb-2">

                    Judul

                </label>

                <input
                    type="text"
                    id="judul"
                    name="judul"
                    value="{{ old('judul', $galeri->judul) }}"
                    class="w-full px-4 py-3
                           border border-gray-300
                           rounded-lg
                           focus:outline-none
                           focus:ring-2
                           focus:ring-[#C8A165]
                           focus:border-[#C8A165]"
                    required>

            </div>


            {{-- =================================================
                 DESKRIPSI
            ================================================== --}}
            <div class="mb-6">

                <label
                    for="deskripsi"
                    class="block text-sm font-semibold
                           text-[#3C2922] mb-2">

                    Deskripsi

                </label>

                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="4"
                    class="w-full px-4 py-3
                           border border-gray-300
                           rounded-lg
                           focus:outline-none
                           focus:ring-2
                           focus:ring-[#C8A165]
                           focus:border-[#C8A165]">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>

            </div>


            {{-- =================================================
                 KATEGORI
            ================================================== --}}
            <div class="mb-6">

                <label
                    for="kategori"
                    class="block text-sm font-semibold
                           text-[#3C2922] mb-2">

                    Kategori

                </label>

                <select
                    id="kategori"
                    name="kategori"
                    class="w-full px-4 py-3
                           border border-gray-300
                           rounded-lg
                           focus:outline-none
                           focus:ring-2
                           focus:ring-[#C8A165]
                           focus:border-[#C8A165]"
                    required>

                    <option
                        value="Foto Utama"
                        {{ old('kategori', $galeri->kategori) == 'Foto Utama' ? 'selected' : '' }}>

                        Foto Utama

                    </option>

                    <option
                        value="Foto Kegiatan"
                        {{ old('kategori', $galeri->kategori) == 'Foto Kegiatan' ? 'selected' : '' }}>

                        Foto Kegiatan

                    </option>

                </select>


                <p class="text-xs text-gray-500 mt-2">

                    Jika memilih Foto Utama, foto utama sebelumnya akan
                    otomatis menjadi Foto Kegiatan.

                </p>

            </div>


            {{-- =================================================
                 FOTO LAMA
            ================================================== --}}
            <div class="mb-6">

                <label
                    class="block text-sm font-semibold
                           text-[#3C2922] mb-2">

                    Foto Saat Ini

                </label>


                <div
                    class="w-64 h-44 rounded-lg
                           overflow-hidden
                           border border-gray-200
                           bg-gray-100">

                    @if ($galeri->foto)

                    <img
                        src="{{ asset('storage/' . $galeri->foto) }}"
                        alt="{{ $galeri->judul }}"
                        class="w-full h-full object-cover">

                    @else

                    <div
                        class="w-full h-full
                                   flex items-center
                                   justify-center
                                   text-gray-400">

                        Tidak ada foto

                    </div>

                    @endif

                </div>

            </div>


            {{-- =================================================
                 FOTO BARU
            ================================================== --}}
            <div class="mb-8">

                <label
                    for="foto"
                    class="block text-sm font-semibold
                           text-[#3C2922] mb-2">

                    Ganti Foto

                </label>

                <input
                    type="file"
                    id="foto"
                    name="foto"
                    accept="image/jpeg,image/png,image/jpg,image/webp"
                    class="w-full px-4 py-3
                           border border-gray-300
                           rounded-lg
                           focus:outline-none
                           focus:ring-2
                           focus:ring-[#C8A165]
                           focus:border-[#C8A165]">


                <p class="text-xs text-gray-500 mt-2">

                    Kosongkan jika tidak ingin mengganti foto.
                    Format JPG, JPEG, PNG, atau WEBP.
                    Maksimal 2 MB.

                </p>

            </div>


            {{-- =================================================
                 BUTTON
            ================================================== --}}
            <div
                class="flex justify-end gap-3
                       pt-4 border-t border-gray-100">


                {{-- BATAL --}}
                <a
                    href="{{ route('admin.tentang.karyawan.index') }}"
                    class="px-5 py-2.5
                           bg-gray-200
                           text-gray-700
                           rounded-lg
                           hover:bg-gray-300
                           transition
                           flex items-center gap-2">

                    <i class="fa-solid fa-xmark text-sm"></i>

                    Batal

                </a>


                {{-- SIMPAN PERUBAHAN --}}
                <button
                    type="submit"
                    class="px-6 py-2.5
                           bg-[#6B4423]
                           text-white
                           rounded-lg
                           font-semibold
                           hover:bg-[#56371C]
                           transition
                           flex items-center gap-2">

                    <i class="fa-solid fa-floppy-disk text-sm"></i>

                    Simpan Perubahan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection