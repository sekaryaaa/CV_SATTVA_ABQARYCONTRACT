@extends('layouts.admin')

@section('title', 'Edit Proyek Masterpiece')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-2xl font-bold text-[#3C2922]">Edit Informasi Proyek</h2>
    <a href="{{ route('proyek.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md text-sm hover:bg-gray-700 transition">
        ← Kembali
    </a>
</div>

{{-- Penangkap Pesan Error --}}
@if ($errors->any())
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md mb-6 shadow-sm" role="alert">
    <p class="font-bold mb-1">Terjadi kesalahan input data:</p>
    <ul class="list-disc pl-5 text-sm">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('proyek.update', $proyek->proyek_id) }}" method="POST" enctype="multipart/form-data" class="space-y-8 pb-12">
    @csrf
    @method('PUT')

    {{-- Container untuk menampung ID galeri yang dihapus secara dinamis --}}
    <div id="deleted-galeri-container"></div>

    {{-- Informasi Utama --}}
    <div class="bg-white p-8 rounded-lg border border-gray-100 shadow-sm space-y-6">
        <h3 class="text-lg font-black text-[#3C2922] border-b pb-2 flex items-center gap-2">
            <i class="fa-solid fa-circle-info text-[#C8A165]"></i> Informasi Dasar Proyek
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Nama Proyek</label>
                <input type="text" name="namaproyek" value="{{ old('namaproyek', $proyek->namaproyek) }}" class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20" required>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Kategori Utama</label>
                <select name="kategoriproyek" id="kategoriproyek" class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Kontruksi" {{ old('kategoriproyek', $proyek->kategoriproyek) == 'Kontruksi' ? 'selected' : '' }}>Kontruksi</option>
                    <option value="Desain Arsitektur" {{ old('kategoriproyek', $proyek->kategoriproyek) == 'Desain Arsitektur' ? 'selected' : '' }}>Desain Arsitektur</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Jenis Proyek</label>
                <select name="jenisproyek" id="jenisproyek" class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20" required>
                    <option value="">-- Pilih Jenis Bangunan --</option>
                    @foreach(['Rumah', 'Kantor', 'Kafe', 'Taman', 'Interior', 'Lainnya'] as $jenis)
                    <option value="{{ $jenis }}" {{ old('jenisproyek', $proyek->jenisproyek) == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Lokasi Kerja</label>
                <input type="text" name="lokasi" value="{{ old('lokasi', $proyek->lokasi) }}" class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20" required>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Nama Klien</label>
                <input type="text" name="klien" value="{{ old('klien', $proyek->klien) }}" class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20" required>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Status Proyek</label>
                <select name="status" id="status" class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20" required>
                    <!-- Opsi akan diisi oleh JavaScript secara dinamis -->
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Progress Persentase (%)</label>
                <input type="number" id="persentase_display" value="{{ old('persentase', $proyek->persentase ?? 0) }}" class="w-full border border-gray-200 rounded-md px-4 py-2.5 bg-gray-50 focus:ring-0 cursor-not-allowed" readonly>
                <div class="mt-2 text-xs text-amber-600 font-semibold" id="progress-hint-text"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Tanggal Mulai</label>
                <input type="date" name="tanggalmulai" value="{{ old('tanggalmulai', $proyek->tanggalmulai ? \Carbon\Carbon::parse($proyek->tanggalmulai)->format('Y-m-d') : '') }}" class="w-full border border-gray-200 rounded-md px-4 py-2.5" required>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Estimasi Selesai</label>
                <input type="date" name="tanggalselesai" value="{{ old('tanggalselesai', $proyek->tanggalselesai ? \Carbon\Carbon::parse($proyek->tanggalselesai)->format('Y-m-d') : '') }}" class="w-full border border-gray-200 rounded-md px-4 py-2.5" required>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Deskripsi Narasi Proyek</label>
            <textarea name="deskripsi" rows="4" class="w-full border border-gray-200 rounded-md px-4 py-2.5 focus:ring-2 focus:ring-[#3C2922]/20" required>{{ old('deskripsi', $proyek->deskripsi) }}</textarea>
        </div>
    </div>

    {{-- Detail Spesifikasi Fleksibel --}}
    <div class="bg-white p-8 rounded-lg border border-gray-100 shadow-sm space-y-6">
        <h3 class="text-lg font-black text-[#3C2922] border-b pb-2 flex items-center gap-2">
            <i class="fa-solid fa-compass-drafting text-[#C8A165]"></i> Detail Spesifikasi Proyek
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Arsitektur Style (Contoh: Japandi, Modern)</label>
                <input type="text" name="style" value="{{ old('style', optional($proyek->detail)->style) }}" class="w-full border border-gray-200 rounded-md px-4 py-2.5">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Ukuran Tanah (Contoh: 10m x 20m)</label>
                <input type="text" name="ukuran_tanah" value="{{ old('ukuran_tanah', optional($proyek->detail)->ukuran_tanah) }}" class="w-full border border-gray-200 rounded-md px-4 py-2.5">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Luas Bangunan/Area (Contoh: 180 m²)</label>
                <input type="text" name="luas_bangunan" value="{{ old('luas_bangunan', optional($proyek->detail)->luas_bangunan) }}" class="w-full border border-gray-200 rounded-md px-4 py-2.5">
            </div>
        </div>

        {{-- Blok Rumah --}}
        <div id="form-kamar-spesifik" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 transition-all duration-300">
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Kamar Tidur</label>
                <input type="number" name="jumlah_kamar_tidur" value="{{ old('jumlah_kamar_tidur', optional($proyek->detail)->jumlah_kamar_tidur) }}" min="0" class="w-full border border-gray-200 rounded-md px-4 py-2.5">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Kamar Mandi</label>
                <input type="number" name="jumlah_kamar_mandi" value="{{ old('jumlah_kamar_mandi', optional($proyek->detail)->jumlah_kamar_mandi) }}" min="0" class="w-full border border-gray-200 rounded-md px-4 py-2.5">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Powder Room</label>
                <input type="number" name="jumlah_powder_room" value="{{ old('jumlah_powder_room', optional($proyek->detail)->jumlah_powder_room) }}" min="0" class="w-full border border-gray-200 rounded-md px-4 py-2.5">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Maid Room</label>
                <input type="number" name="jumlah_maid_room" value="{{ old('jumlah_maid_room', optional($proyek->detail)->jumlah_maid_room) }}" min="0" class="w-full border border-gray-200 rounded-md px-4 py-2.5">
            </div>
        </div>

        {{-- Blok Infrastruktur Umum --}}
        <div id="form-infrastruktur-umum" class="grid grid-cols-1 md:grid-cols-3 gap-6 transition-all duration-300">
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Daya Listrik (Contoh: 3500 VA)</label>
                <input type="text" name="daya_listrik" value="{{ old('daya_listrik', optional($proyek->detail)->daya_listrik) }}" class="w-full border border-gray-200 rounded-md px-4 py-2.5">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Sumber Air (Contoh: PDAM / Sumur Bor)</label>
                <input type="text" name="sumber_air" value="{{ old('sumber_air', optional($proyek->detail)->sumber_air) }}" class="w-full border border-gray-200 rounded-md px-4 py-2.5">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Material Utama (Contoh: Struktur Baja, WPC)</label>
                <input type="text" name="material_utama" value="{{ old('material_utama', optional($proyek->detail)->material_utama) }}" class="w-full border border-gray-200 rounded-md px-4 py-2.5">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Kapasitas Garasi Mobil</label>
                <input type="number" name="jumlah_mobil" value="{{ old('jumlah_mobil', optional($proyek->detail)->jumlah_mobil) }}" min="0" class="w-full border border-gray-200 rounded-md px-4 py-2.5">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Jumlah Lantai</label>
                <input type="number" name="jumlah_lantai" value="{{ old('jumlah_lantai', optional($proyek->detail)->jumlah_lantai) }}" min="0" class="w-full border border-gray-200 rounded-md px-4 py-2.5">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Keterangan Tambahan Lainnya</label>
            <textarea name="keterangan_lain" rows="2" placeholder="Tulis catatan fasilitas spesifik di sini..." class="w-full border border-gray-200 rounded-md px-4 py-2.5">{{ old('keterangan_lain', optional($proyek->detail)->keterangan_lain) }}</textarea>
        </div>
    </div>

    {{-- File Media & Galeri Berpasangan --}}
    <div class="bg-white p-8 rounded-lg border border-gray-100 shadow-sm space-y-6">
        <h3 class="text-lg font-black text-[#3C2922] border-b pb-2 flex items-center gap-2">
            <i class="fa-solid fa-images text-[#C8A165]"></i> File Media & Tim Konstruksi
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Cover Utama Proyek (Biarkan kosong jika tidak diganti)</label>
                <input type="file" name="gambarproyek" class="w-full border border-gray-200 rounded-md px-4 py-2 bg-white">
                @if($proyek->gambarproyek)
                <p class="text-xs text-gray-400 mt-1">File saat ini: <span class="text-[#3C2922] font-semibold underline">{{ $proyek->gambarproyek }}</span></p>
                @endif
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Dokumentasi Video Proyek (Biarkan kosong jika tidak diganti)</label>
                <input type="file" name="video" class="w-full border border-gray-200 rounded-md px-4 py-2 bg-white">
                @if($proyek->video)
                <p class="text-xs text-gray-400 mt-1">File saat ini: <span class="text-[#3C2922] font-semibold underline">{{ $proyek->video }}</span></p>
                @endif
            </div>
        </div>

        {{-- Galeri Foto Pendukung Dinamis --}}
        <div>
            <div class="flex justify-between items-center mb-2">
                <label class="block text-xs font-bold uppercase text-gray-400">Galeri Foto Pendukung + Detail Keterangan</label>
                <button type="button" id="btn-tambah-galeri" class="px-3 py-1 bg-[#C8A165] text-[#3C2922] text-xs font-bold rounded-md hover:bg-[#3C2922] hover:text-white transition">
                    + Tambah Item Galeri
                </button>
            </div>

            <div id="container-galeri" class="space-y-4">
                {{-- Render data galeri lama --}}
                @if($proyek->galeri && $proyek->galeri->count() > 0)
                @foreach($proyek->galeri as $index => $g)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-gray-50 rounded-md border border-gray-200 item-galeri relative">
                    <input type="hidden" name="galeri_id[]" value="{{ $g->id }}">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Ubah Foto Galeri (Kosongkan jika tidak diganti)</label>
                        <input type="file" name="foto_galeri_update[{{ $g->id }}]" class="w-full border border-gray-200 bg-white rounded-md px-3 py-1.5 text-sm">
                        <p class="text-[10px] text-gray-400 mt-0.5">Eksis: {{ $g->foto }}</p>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Detail/Keterangan Foto</label>
                        <div class="flex gap-2">
                            <input type="text" name="detail_galeri_update[{{ $g->id }}]" value="{{ old('detail_galeri_update.'.$g->id, $g->keterangan) }}" class="w-full border border-gray-200 bg-white rounded-md px-3 py-1.5 text-sm">
                            <button type="button" class="btn-hapus-eksis px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-md hover:bg-red-700 transition" data-id="{{ $g->id }}">Hapus</button>
                        </div>
                    </div>
                </div>
                @endforeach
                @endif
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-gray-400 mb-3">Pilih Tim Ahli Terlibat (Karyawan)</label>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 p-4 bg-gray-50 rounded-md border border-gray-100">
                @foreach($karyawan as $k)
                @php
                $oldKaryawanId = $proyek->karyawan->pluck('id')->toArray();
                $selectedId = old('karyawan_ids', $oldKaryawanId);
                $checked = in_array($k->id, (array) $selectedId) ? 'checked' : '';
                @endphp
                <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 cursor-pointer hover:text-[#3C2922]">
                    <input type="checkbox" name="karyawan_ids[]" value="{{ $k->id }}" {{ $checked }} class="rounded-md text-[#3C2922] focus:ring-[#3C2922]">
                    {{ $k->nama }}
                </label>
                @endforeach
            </div>
        </div>
    </div>

    <div class="flex justify-end pt-4">
        <button type="submit" class="px-8 py-3 bg-[#3C2922] text-white font-bold rounded-md shadow-md hover:bg-[#C8A165] hover:text-[#3C2922] transition duration-200">
            <i class="fa-solid fa-floppy-disk mr-1"></i> Perbarui Hasil Mahakarya
        </button>
    </div>
</form>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const jenisProyekSelect = document.getElementById('jenisproyek');
        const formKamar = document.getElementById('form-kamar-spesifik');
        const formInfra = document.getElementById('form-infrastruktur-umum');

        function sesuaikanForm() {
            if (jenisProyekSelect.value === 'Rumah') {
                formKamar.style.display = 'grid';
                formInfra.style.display = 'none';
            } else if (['Kafe', 'Kantor', 'Taman', 'Interior'].includes(jenisProyekSelect.value)) {
                formKamar.style.display = 'none';
                formInfra.style.display = 'grid';
            } else {
                formKamar.style.display = 'none';
                formInfra.style.display = 'none';
            }
        }

        jenisProyekSelect.addEventListener('change', sesuaikanForm);
        sesuaikanForm();

        // LOGIC JAVASCRIPT UNTUK TAMBAH FOTO + DETAIL FOTO SECARA DINAMIS
        const btnTambahGaleri = document.getElementById('btn-tambah-galeri');
        const containerGaleri = document.getElementById('container-galeri');

        btnTambahGaleri.addEventListener('click', function() {
            const barisBaru = document.createElement('div');
            barisBaru.className = "grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-gray-50 rounded-md border border-gray-200 item-galeri relative pt-8 md:pt-4";
            barisBaru.innerHTML = `
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">File Foto Galeri</label>
                    <input type="file" name="foto_galeri[]" class="w-full border border-gray-200 bg-white rounded-md px-3 py-1.5 text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Detail/Keterangan Foto</label>
                    <div class="flex gap-2">
                        <input type="text" name="detail_galeri[]" placeholder="Contoh: Detail Interior Dapur" class="w-full border border-gray-200 bg-white rounded-md px-3 py-1.5 text-sm">
                        <button type="button" class="btn-hapus-item px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-md hover:bg-red-700 transition">Hapus</button>
                    </div>
                </div>
            `;
            containerGaleri.appendChild(barisBaru);

            // Pasang event listener untuk tombol hapus baris yang baru dibuat
            barisBaru.querySelector('.btn-hapus-item').addEventListener('click', function() {
                barisBaru.remove();
            });
        });

        // Event listener untuk hapus galeri eksis
        document.querySelectorAll('.btn-hapus-eksis').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                
                // Masukkan ke input hidden deleted_galeri_ids[]
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'deleted_galeri_ids[]';
                input.value = id;
                document.getElementById('deleted-galeri-container').appendChild(input);

                // Hapus elemen dari DOM
                this.closest('.item-galeri').remove();
            });
        });

        // LOGIC JAVASCRIPT UNTUK PETUNJUK PROGRESS DINAMIS & STATUS OTOMATIS
        const kategoriSelect = document.getElementById('kategoriproyek');
        const statusSelect = document.getElementById('status');
        const persentaseDisplay = document.getElementById('persentase_display');
        const progressHint = document.getElementById('progress-hint-text');
        
        // Nilai awal untuk penyesuaian edit/old value
        const initialStatus = "{{ old('status', $proyek->status ?? '') }}";
        const initialPersentase = "{{ old('persentase', $proyek->persentase ?? 0) }}";

        const opsiDesain = [
            { text: 'Konsep & Layout (20%)', value: 'Konsep & Layout', pct: 20, hint: '💡 Tahap Desain: Konsep / Denah' },
            { text: '3D Render & Modeling (50%)', value: '3D Render & Modeling', pct: 50, hint: '💡 Tahap Desain: 3D Render' },
            { text: 'Gambar Teknis DED & RAB (80%)', value: 'Gambar Teknis DED & RAB', pct: 80, hint: '💡 Tahap Desain: DED / RAB' },
            { text: 'Selesai Dokumen (100%)', value: 'Selesai Dokumen', pct: 100, hint: '✅ Tahap Desain: Selesai Dokumen' },
            { text: 'Proyek Mandek / Stagnan', value: 'Proyek Mandek / Stagnan', pct: null, hint: '⚠️ Proyek Mandek / Stagnan (Persentase Dikunci)' }
        ];

        const opsiKonstruksi = [
            { text: 'Pematangan Lahan & Fondasi (20%)', value: 'Pematangan Lahan & Fondasi', pct: 20, hint: '💡 Tahap Konstruksi: Fondasi' },
            { text: 'Struktur Utama Bangunan (50%)', value: 'Struktur Utama Bangunan', pct: 50, hint: '💡 Tahap Konstruksi: Struktur Utama' },
            { text: 'Finishing & Utilitas (80%)', value: 'Finishing & Utilitas', pct: 80, hint: '💡 Tahap Konstruksi: Finishing / Utilitas' },
            { text: 'Serah Terima Kunci (100%)', value: 'Serah Terima Kunci', pct: 100, hint: '✅ Tahap Konstruksi: Serah Terima Kunci' },
            { text: 'Proyek Mandek / Stagnan', value: 'Proyek Mandek / Stagnan', pct: null, hint: '⚠️ Proyek Mandek / Stagnan (Persentase Dikunci)' }
        ];

        function perbaruiStatusDanPersentase() {
            const kategori = kategoriSelect.value;
            const listOpsi = kategori === 'Desain Arsitektur' ? opsiDesain : (kategori === 'Kontruksi' ? opsiKonstruksi : []);
            
            // Simpan status terpilih saat ini
            const currentSelectedValue = statusSelect.value || initialStatus;

            // Kosongkan select
            statusSelect.innerHTML = '<option value="">-- Pilih Status Proyek --</option>';

            listOpsi.forEach(opt => {
                const el = document.createElement('option');
                el.value = opt.value;
                el.textContent = opt.text;
                if (opt.value === currentSelectedValue) {
                    el.selected = true;
                }
                statusSelect.appendChild(el);
            });

            updatePersentaseVal();
        }

        function updatePersentaseVal() {
            const kategori = kategoriSelect.value;
            const selectedStatus = statusSelect.value;

            if (selectedStatus === 'Proyek Mandek / Stagnan') {
                persentaseDisplay.value = initialPersentase || 0;
                progressHint.innerText = '⚠️ Proyek Mandek / Stagnan (Persentase Dikunci)';
            } else {
                const listOpsi = kategori === 'Desain Arsitektur' ? opsiDesain : (kategori === 'Kontruksi' ? opsiKonstruksi : []);
                const match = listOpsi.find(opt => opt.value === selectedStatus);
                if (match) {
                    persentaseDisplay.value = match.pct;
                    progressHint.innerText = match.hint;
                } else {
                    persentaseDisplay.value = 0;
                    progressHint.innerText = '';
                }
            }
        }

        if (kategoriSelect && statusSelect) {
            kategoriSelect.addEventListener('change', perbaruiStatusDanPersentase);
            statusSelect.addEventListener('change', updatePersentaseVal);
            perbaruiStatusDanPersentase();
        }
    });
</script>
@endsection