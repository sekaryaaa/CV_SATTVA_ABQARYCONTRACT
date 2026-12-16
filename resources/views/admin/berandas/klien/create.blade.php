@extends('layouts.admin')

@section('title', 'Tambah Klien')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-[#3C2922]">
        Tambah Klien
    </h1>
    <p class="text-sm text-gray-500 mt-1">
        Lengkapi informasi Klien perusahaan.
    </p>
</div>

<form
    action="{{ route('admin.berandas.klien.store') }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf
    <div class="bg-white rounded-xl shadow-lg p-8 space-y-8">

        {{-- klien --}}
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
                        value="{{ old('nama') }}"
                        class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-[#8B5E3C]"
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

                    @error('logo')
                    <small class="text-red-500">
                        {{ $message }}
                    </small>
                    @enderror

                    <img
                        id="preview"
                        class="hidden mt-4 rounded-lg shadow-md w-full max-w-md"
                        alt="Preview logo">
                </div>
            </div>
        </div>

        {{-- ================= BUTTON ================= --}}
        <div class="flex justify-end gap-3 pt-5 border-t">

            <a
                href="{{ route('admin.berandas.index') }}"
                class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">

                Batal

            </a>

            <button
                type="submit"
                class="px-8 py-3 bg-[#8B5E3C] hover:bg-[#6F4B2F] text-white rounded-lg font-semibold">
                Simpan klien
            </button>
        </div>
    </div>
</form>

@endsection

@push('scripts')

<script>
    document.getElementById('logo').addEventListener('change', function(e) {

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