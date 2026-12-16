@extends('layouts.admin')

@section('title', 'Edit Layanan')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-[#3C2922]">
        Edit Layanan
    </h1>

    <p class="text-sm text-gray-500 mt-1">
        Perbarui informasi layanan perusahaan.
    </p>
</div>


<form
    action="{{ route('admin.berandas.layanan.update', $layanan->id) }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="bg-white rounded-xl shadow-lg p-8 space-y-8">

        {{-- ================= LAYANAN ================= --}}
        <div>

            <h2 class="text-lg font-semibold text-[#3C2922] mb-5 border-b pb-2">
                Layanan
            </h2>


            <div class="grid md:grid-cols-2 gap-6">

                {{-- JUDUL --}}
                <div>

                    <label class="block font-medium mb-2">
                        Judul
                    </label>

                    <input
                        type="text"
                        name="judul"
                        value="{{ old('judul', $layanan->judul) }}"
                        class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-[#8B5E3C] focus:border-[#8B5E3C]"
                        placeholder="Masukkan judul layanan">

                    @error('judul')
                    <small class="text-red-500">
                        {{ $message }}
                    </small>
                    @enderror

                </div>


                {{-- GAMBAR --}}
                <div>

                    <label class="block font-medium mb-2">
                        Gambar Layanan
                    </label>

                    <input
                        type="file"
                        name="gambar"
                        id="gambar"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="w-full border rounded-lg p-2">

                    <p class="text-xs text-gray-400 mt-1">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </p>

                    @error('gambar')
                    <small class="text-red-500">
                        {{ $message }}
                    </small>
                    @enderror

                </div>

            </div>


            {{-- PREVIEW GAMBAR --}}
            <div class="mt-6">

                <label class="block font-medium mb-2">
                    Gambar Layanan Saat Ini
                </label>

                @if($layanan->gambar)

                <img
                    id="preview"
                    src="{{ asset('storage/' . $layanan->gambar) }}"
                    class="w-full max-w-md h-56 object-cover rounded-lg shadow border border-gray-200"
                    alt="Gambar Layanan">

                @else

                <img
                    id="preview"
                    class="hidden w-full max-w-md h-56 object-cover rounded-lg shadow border border-gray-200"
                    alt="Preview Gambar">

                <p
                    id="noImage"
                    class="text-sm text-gray-400 italic">
                    Belum ada gambar layanan.
                </p>

                @endif

            </div>


            {{-- DESKRIPSI --}}
            <div class="mt-6">

                <label class="block font-medium mb-2">
                    Deskripsi
                </label>

                <textarea
                    name="deskripsi"
                    rows="5"
                    class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-[#8B5E3C] focus:border-[#8B5E3C]"
                    placeholder="Masukkan deskripsi layanan">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>

                @error('deskripsi')
                <small class="text-red-500">
                    {{ $message }}
                </small>
                @enderror

            </div>

        </div>


        {{-- ================= BUTTON ================= --}}
        <div class="flex justify-end gap-3 pt-5 border-t">

            <a
                href="{{ route('admin.berandas.index') }}"
                class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition font-semibold">

                Batal

            </a>


            <button
                type="submit"
                class="px-8 py-3 bg-[#8B5E3C] hover:bg-[#6F4B2F] text-white rounded-lg font-semibold transition">

                Simpan Perubahan

            </button>

        </div>

    </div>

</form>

@endsection


@push('scripts')

<script>
    const gambarInput = document.getElementById('gambar');
    const preview = document.getElementById('preview');
    const noImage = document.getElementById('noImage');

    if (gambarInput) {

        gambarInput.addEventListener('change', function(e) {

            const file = e.target.files[0];

            if (file) {

                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');

                if (noImage) {
                    noImage.classList.add('hidden');
                }

            }

        });

    }
</script>

@endpush