@extends('layouts.admin')

@section('title', 'Edit Konten Beranda')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-[#3C2922]">
        Edit Konten Beranda
    </h1>
    <p class="text-sm text-gray-500 mt-1">
        Perbarui informasi yang ditampilkan pada halaman beranda website.
    </p>
</div>

<form action="{{ route('admin.berandas.update', $berandas->id) }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="bg-white rounded-xl shadow-lg p-8 space-y-8">

        {{-- ================= HERO ================= --}}
        <div>

            <h2 class="text-lg font-semibold text-[#3C2922] border-b pb-2 mb-5">
                Hero Banner
            </h2>

            <div class="grid md:grid-cols-2 gap-6">

                <div>

                    <label class="block font-medium mb-2">
                        Slogan Utama
                    </label>

                    <input
                        type="text"
                        name="slogan_utama"
                        value="{{ old('slogan_utama',$berandas->slogan_utama) }}"
                        class="w-full border rounded-lg p-3">

                    @error('slogan_utama')
                    <small class="text-red-500">{{ $message }}</small>
                    @enderror

                </div>

                <div>

                    <label class="block font-medium mb-2">
                        Hero Banner
                    </label>

                    <input
                        type="file"
                        name="gambar_hero"
                        id="gambar_hero"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="w-full border rounded-lg p-2">

                    @error('gambar_hero')
                    <small class="text-red-500">{{ $message }}</small>
                    @enderror

                </div>

            </div>

            {{-- Preview gambar lama --}}
            @if($berandas->gambar_hero)

            <div class="mt-6">

                <label class="block font-medium mb-2">
                    Hero Banner Saat Ini
                </label>

                <img
                    id="preview"
                    src="{{ asset('storage/'.$berandas->gambar_hero) }}"
                    class="w-full max-w-md rounded-lg shadow">

            </div>

            @else

            <img
                id="preview"
                class="hidden w-full max-w-md rounded-lg shadow mt-6">

            @endif

            <div class="mt-6">

                <label class="block font-medium mb-2">
                    Sub Slogan
                </label>

                <textarea
                    name="sub_slogan"
                    rows="4"
                    class="w-full border rounded-lg p-3">{{ old('sub_slogan',$berandas->sub_slogan) }}</textarea>

                @error('sub_slogan')
                <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>
        </div>

        {{-- Tombol --}}
        <div class="border-t pt-6 flex justify-end gap-3">

            <a href="{{ route('admin.berandas.index') }}"
                class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition">

                Batal

            </a>

            <button
                type="submit"
                class="px-8 py-3 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg font-semibold transition">

                Simpan Perubahan

            </button>

        </div>

    </div>

</form>

@endsection

@push('scripts')

<script>
    document.getElementById('gambar_hero').addEventListener('change', function(e) {

        let file = e.target.files[0];

        if (file) {

            let preview = document.getElementById('preview');

            preview.src = URL.createObjectURL(file);

            preview.classList.remove('hidden');

        }

    });
</script>

@endpush