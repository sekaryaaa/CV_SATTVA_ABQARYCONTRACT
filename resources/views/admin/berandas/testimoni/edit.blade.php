@extends('layouts.admin')
@section('title', 'Edit Testimoni')
@section('content')

<div class="mb-6">

    <h1 class="text-2xl font-bold text-[#3C2922]">
        Edit Testimoni
    </h1>

    <p class="text-sm text-gray-500 mt-1">
        Perbarui gambar testimoni dari klien.
    </p>

</div>

<form
    action="{{ route('admin.berandas.testimoni.update', $testimoni->id) }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="bg-white rounded-xl shadow-lg p-8">

        {{-- ================= GAMBAR LAMA ================= --}}
        <div class="mb-8">

            <label class="block font-medium mb-3">
                Gambar Testimoni Saat Ini
            </label>

            <img
                src="{{ asset('storage/' . $testimoni->gambar) }}"
                alt="Gambar Testimoni"
                class="w-full max-w-md rounded-lg shadow-md border">

        </div>


        {{-- ================= GAMBAR BARU ================= --}}
        <div>

            <label class="block font-medium mb-2">
                Ganti Gambar Testimoni
            </label>

            <input
                type="file"
                name="gambar"
                id="gambar"
                accept=".jpg,.jpeg,.png,.webp"
                class="w-full border border-gray-300 rounded-lg p-2">

            @error('gambar')
            <small class="text-red-500 block mt-1">
                {{ $message }}
            </small>
            @enderror

            <p class="text-xs text-gray-500 mt-2">
                Kosongkan jika tidak ingin mengganti gambar.
                Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
            </p>

            {{-- PREVIEW GAMBAR BARU --}}
            <img
                id="preview"
                class="hidden mt-4 rounded-lg shadow-md w-full max-w-md"
                alt="Preview gambar baru">

        </div>

        {{-- ================= BUTTON ================= --}}
        <div class="flex justify-end gap-3 pt-6 mt-8 border-t">
            <a
                href="{{ route('admin.berandas.index') }}"
                class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
                Batal
            </a>

            <button
                type="submit"
                class="px-8 py-3 bg-[#8B5E3C] hover:bg-[#6F4B2F] text-white rounded-lg font-semibold">
                Simpan Perubahan
            </button>
        </div>
    </div>
</form>

@endsection


@push('scripts')

<script>
    document.getElementById('gambar').addEventListener('change', function(e) {

        const preview = document.getElementById('preview');
        const file = e.target.files[0];

        if (file) {

            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');

        } else {

            preview.src = '';
            preview.classList.add('hidden');

        }

    });
</script>

@endpush