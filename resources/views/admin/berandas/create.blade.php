@extends('layouts.admin')
@section('title', 'Tambah Konten Beranda')
@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-[#3C2922]">
        Tambah Konten Beranda
    </h1>
    <p class="text-sm text-gray-500 mt-1">
        Lengkapi informasi yang akan ditampilkan pada halaman beranda website.
    </p>
</div>

<form action="{{ route('admin.berandas.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="bg-white rounded-xl shadow-lg p-8 space-y-8">

        {{-- ================= HERO ================= --}}
        <div>
            <h2 class="text-lg font-semibold text-[#3C2922] mb-5 border-b pb-2">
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
                        value="{{ old('slogan_utama') }}"
                        class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-[#8B5E3C]">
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

                    <img
                        id="preview"
                        class="hidden mt-4 rounded-lg shadow-md w-full max-w-md">
                </div>
            </div>

            <div class="mt-6">
                <label class="block font-medium mb-2">
                    Sub Slogan
                </label>
                <textarea
                    name="sub_slogan"
                    rows="4"
                    class="w-full border rounded-lg p-3">{{ old('sub_slogan') }}</textarea>

                @error('sub_slogan')
                <small class="text-red-500">{{ $message }}</small>
                @enderror
            </div>
        </div>

        {{-- ================= BUTTON ================= --}}
        <div class="flex justify-end gap-3 pt-5 border-t">
            <a href="{{ route('admin.berandas.index') }}"
                class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">Batal
            </a>

            <button
                type="submit"
                class="px-8 py-3 bg-[#8B5E3C] hover:bg-[#6F4B2F] text-white rounded-lg font-semibold">
                Simpan Konten
            </button>
        </div>
    </div>
</form>

@endsection
@push('scripts')

<script>
    document.getElementById('gambar_hero').addEventListener('change', function(e) {

        const preview = document.getElementById('preview');
        const file = e.target.files[0];

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        }
    });
</script>

@endpush