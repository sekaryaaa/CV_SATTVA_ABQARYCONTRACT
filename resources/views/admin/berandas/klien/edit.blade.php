@extends('layouts.admin')

@section('title', 'Edit Klien')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-[#3C2922]">
        Edit Klien
    </h1>

    <p class="text-sm text-gray-500 mt-1">
        Perbarui informasi Klien perusahaan.
    </p>
</div>


<form
    action="{{ route('admin.berandas.klien.update', $klien->id) }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="bg-white rounded-xl shadow-lg p-8 space-y-8">

        {{-- klien  --}}
        <div>
            <h2 class="text-lg font-semibold text-[#3C2922] mb-5 border-b pb-2">
                klien
            </h2>
            <div class="grid md:grid-cols-2 gap-6">
                {{-- nama --}}
                <div>
                    <label class="block font-medium mb-2">
                        nama
                    </label>

                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama', $klien->nama) }}"
                        class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-[#8B5E3C] focus:border-[#8B5E3C]"
                        placeholder="Masukkan nama klien">

                    @error('nama')
                    <small class="text-red-500">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                {{-- logo --}}
                <div>

                    <label class="block font-medium mb-2">
                        logo klien
                    </label>

                    <input
                        type="file"
                        name="logo"
                        id="logo"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="w-full border rounded-lg p-2">

                    <p class="text-xs text-gray-400 mt-1">
                        Kosongkan jika tidak ingin mengganti logo.
                    </p>

                    @error('logo')
                    <small class="text-red-500">
                        {{ $message }}
                    </small>
                    @enderror
                </div>
            </div>

            {{-- PREVIEW logo --}}
            <div class="mt-6">

                <label class="block font-medium mb-2">
                    logo klien Saat Ini
                </label>

                @if($klien->logo)
                <img
                    id="preview"
                    src="{{ asset('storage/' . $klien->logo) }}"
                    class="w-full max-w-md h-56 object-cover rounded-lg shadow border border-gray-200"
                    alt="logo klien">
                @else

                <img
                    id="preview"
                    class="hidden w-full max-w-md h-56 object-cover rounded-lg shadow border border-gray-200"
                    alt="Preview logo">
                <p
                    id="noImage"
                    class="text-sm text-gray-400 italic">
                    Belum ada logo klien.
                </p>
                @endif
            </div>
        </div>

        {{-- BUTTON  --}}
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
    const logoInput = document.getElementById('logo');
    const preview = document.getElementById('preview');
    const noImage = document.getElementById('noImage');

    if (logoInput) {
        logoInput.addEventListener('change', function(e) {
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