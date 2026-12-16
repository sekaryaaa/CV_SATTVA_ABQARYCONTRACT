@extends('layouts.admin')

@section('title', 'Daftar Proyek - CV SATTVA')

@section('content')
{{-- SEKSI STATISTIK DINAMIS REAL-TIME --}}
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5 mb-8">
    <div class="bg-white p-5 rounded-lg border border-gray-100 shadow-sm flex items-center justify-between">
        <div>
            <span class="text-xs font-bold text-gray-400 uppercase block">Total Proyek</span>
            <span class="text-2xl font-black text-[#3C2922] mt-1 block">{{ $totalProyek }}</span>
        </div>
        <div class="w-12 h-12 bg-[#3C2922]/5 text-[#3C2922] rounded-md flex items-center justify-center text-xl shadow-inner">
            <i class="fa-solid fa-folder-tree"></i>
        </div>
    </div>
    <div class="bg-white p-5 rounded-lg border border-gray-100 shadow-sm flex items-center justify-between">
        <div>
            <span class="text-xs font-bold text-gray-400 uppercase block">Konstruksi</span>
            <span class="text-2xl font-black text-amber-600 mt-1 block">{{ $totalKonstruksi }}</span>
        </div>
        <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-md flex items-center justify-center text-xl">
            <i class="fa-solid fa-building-chimney"></i>
        </div>
    </div>
    <div class="bg-white p-5 rounded-lg border border-gray-100 shadow-sm flex items-center justify-between">
        <div>
            <span class="text-xs font-bold text-gray-400 uppercase block">Desain Arsitektur</span>
            <span class="text-2xl font-black text-blue-600 mt-1 block">{{ $totalDesain }}</span>
        </div>
        <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-md flex items-center justify-center text-xl">
            <i class="fa-solid fa-compass-drafting"></i>
        </div>
    </div>
    <div class="bg-white p-5 rounded-lg border border-gray-100 shadow-sm flex items-center justify-between">
        <div>
            <span class="text-xs font-bold text-gray-400 uppercase block">Selesai</span>
            <span class="text-2xl font-black text-emerald-600 mt-1 block">{{ $totalSelesai }}</span>
        </div>
        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-md flex items-center justify-center text-xl">
            <i class="fa-solid fa-circle-check"></i>
        </div>
    </div>
</div>

<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="text-3xl font-extrabold text-[#3C2922] tracking-wide">Daftar Proyek</h2>
        <p class="text-sm text-gray-500 mt-1">Kelola portofolio mahakarya desain arsitektur dan konstruksi CV SATTVA.</p>
    </div>
    <a href="{{ route('proyek.create') }}"
        class="px-5 py-2.5 bg-[#3C2922] text-white font-bold rounded-md shadow-sm hover:bg-[#C8A165] hover:text-[#3C2922] transition duration-200 flex items-center gap-2">
        <i class="fa-solid fa-plus text-sm"></i> Tambah Proyek Baru
    </a>
</div>

<div class="bg-white rounded-lg border border-gray-100 shadow-sm p-6">
    @if($proyek->isEmpty())
    <div class="text-center py-12 text-gray-400">
        <div class="text-5xl mb-3"><i class="fa-regular fa-folder-open"></i></div>
        <p class="font-medium">Belum ada data proyek terdaftar</p>
    </div>
    @else
    <div class="overflow-x-auto">
        <table id="proyek-table" class="min-w-full divide-y divide-gray-100">
            <thead>
                <tr class="text-left text-xs font-bold uppercase tracking-wider text-gray-400 bg-gray-50">
                    <th class="px-4 py-3 rounded-l-md">No</th>
                    <th class="px-4 py-3">Cover</th>
                    <th class="px-4 py-3">Nama Proyek</th>
                    <th class="px-4 py-3">Kategori & Jenis</th>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-center rounded-r-md">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-sm font-medium text-gray-700">
                @foreach ($proyek as $index => $item)
                <tr class="hover:bg-gray-50/80 transition">
                    <td class="px-4 py-4 text-gray-400">{{ $index + 1 }}</td>
                    <td class="px-4 py-4">
                        @if ($item->gambarproyek)
                        <img src="{{ asset('storage/'.$item->gambarproyek) }}" class="w-20 h-14 object-cover rounded-md border border-gray-100 shadow-sm">
                        @else
                        <div class="w-20 h-14 bg-gray-100 rounded-md flex items-center justify-center text-xs text-gray-400">No Image</div>
                        @endif
                    </td>
                    <td class="px-4 py-4">
                        <span class="font-bold text-[#3C2922] block">{{ $item->namaproyek }}</span>
                        <span class="text-xs text-gray-400 block mt-0.5">Klien: {{ $item->klien }}</span>
                    </td>
                    <td class="px-4 py-4">
                        <span class="px-2.5 py-1 text-xs font-bold rounded-md bg-[#3C2922]/5 text-[#3C2922] inline-block">{{ $item->kategoriproyek }}</span>
                        <span class="text-xs text-gray-500 block mt-1"><i class="fa-solid fa-cube text-[10px] mr-1"></i>{{ $item->jenisproyek }}</span>
                    </td>
                    <td class="px-4 py-4 text-gray-500 text-xs">
                        <i class="fa-solid fa-location-dot mr-1"></i>{{ $item->lokasi }}
                    </td>
                    <td class="px-4 py-4">
                        <div class="space-y-1.5">
                            @if(in_array(strtolower($item->status), ['selesai', 'selesai dokumen', 'serah terima kunci']))
                            <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full inline-block">Selesai</span>
                            @elseif(in_array(strtolower($item->status), ['on-progress', 'sedang berjalan', 'konsep & layout', '3d render & modeling', 'gambar teknis ded & rab', 'pematangan lahan & fondasi', 'struktur utama bangunan', 'finishing & utilitas']))
                            <span class="text-xs font-bold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full inline-block">On-Progress</span>
                            @elseif(in_array(strtolower($item->status), ['mandek', 'proyek mandek / stagnan']))
                            <span class="text-xs font-bold text-rose-700 bg-rose-50 px-2.5 py-1 rounded-full inline-block">Mandek</span>
                            @else
                            <span class="text-xs font-bold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-full inline-block">Perencanaan</span>
                            @endif

                            {{-- Progress Bar Mini --}}
                            <div class="w-full bg-gray-100 rounded-full h-1.5" style="min-width: 80px;">
                                <div class="bg-amber-500 h-1.5 rounded-full" style="width: {{ $item->persentase ?? 0 }}%"></div>
                            </div>
                            <span class="text-[10px] text-gray-400 font-bold block">{{ $item->persentase ?? 0 }}% Progress</span>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex items-center justify-center gap-3">
                            {{-- BUTTON POP-UP DETAIL --}}
                            <button type="button"
                                class="text-emerald-600 hover:text-emerald-800 flex items-center gap-1 transition font-bold text-xs bg-emerald-50 px-2 py-1 rounded-md"
                                onclick="openModalProyek({{ json_encode($item) }}, {{ json_encode($item->detail) }}, {{ json_encode($item->karyawan) }}, {{ json_encode($item->galeri) }})">
                                <i class="fa-solid fa-eye"></i> Detail
                            </button>

                            <a href="{{ route('proyek.edit', $item->proyek_id) }}" class="text-blue-600 hover:text-blue-800 flex items-center gap-1 transition text-xs">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>
                            <form action="{{ route('proyek.destroy', $item->proyek_id) }}" method="POST" class="inline border-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 flex items-center gap-1 transition text-xs border-0"
                                    onclick="return confirm('Hapus permanen?')">
                                    <i class="fa-solid fa-trash-can"></i> Hapus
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

{{-- MODAL POP-UP DETAIL INTERAKTIF --}}
<div id="modalDetailProyek" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-2xl rounded-lg shadow-xl border overflow-hidden transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
        <div class="px-6 py-4 bg-[#3C2922] text-white flex justify-between items-center rounded-t-lg">
            <h3 class="font-bold text-lg" id="modalNamaProyek">Detail Informasi Proyek</h3>
            <button onclick="closeModalProyek()" class="text-white/70 hover:text-white text-xl font-bold">&times;</button>
        </div>
        <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto text-sm text-gray-700">
            {{-- COVER IMAGE PREVIEW --}}
            <div id="modalCoverContainer" class="hidden mb-4 border border-gray-200 p-1 bg-gray-50 rounded-md">
                <img id="modalCoverImg" src="" class="w-full h-64 object-cover rounded-md">
            </div>

            {{-- DOKUMENTASI VIDEO PREVIEW --}}
            <div id="modalVideoContainer" class="hidden mb-4 border border-gray-200 p-1 bg-gray-50 rounded-md">
                <h5 class="font-bold text-[#3C2922] mb-1.5 uppercase text-xs flex items-center gap-1">
                    <i class="fa-solid fa-video text-[#C8A165]"></i> Dokumentasi Video Proyek
                </h5>
                <video id="modalVideoPlayer" controls class="w-full rounded-md">
                    <source id="modalVideoSource" src="" type="video/mp4">
                    Browser Anda tidak mendukung video tag.
                </video>
            </div>

            <p><strong>Narasi Deskripsi:</strong> <span id="modalDeskripsi" class="text-gray-500 block mt-1"></span></p>
            <hr class="border-gray-100">

            <div class="grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-md">
                <div><strong>Klien:</strong> <span id="modalKlien" class="text-gray-500 block"></span></div>
                <div><strong>Lokasi:</strong> <span id="modalLokasi" class="text-gray-500 block"></span></div>
                <div><strong>Tanggal Mulai:</strong> <span id="modalTglMulai" class="text-gray-500 block"></span></div>
                <div><strong>Estimasi Selesai:</strong> <span id="modalTglSelesai" class="text-gray-500 block"></span></div>
            </div>

            <h4 class="font-bold text-[#3C2922] border-b pb-1 mt-2 flex items-center gap-1"><i class="fa-solid fa-sliders text-[#C8A165]"></i> Spesifikasi Teknis</h4>
            <div class="grid grid-cols-3 gap-3 text-xs bg-amber-50/40 p-4 rounded-md border border-amber-100">
                <div><strong>Style:</strong> <span id="modalStyle" class="text-gray-600 block"></span></div>
                <div><strong>Ukuran Tanah:</strong> <span id="modalUkuranTanah" class="text-gray-600 block"></span></div>
                <div><strong>Luas Bangunan:</strong> <span id="modalLuas" class="text-gray-600 block"></span></div>
            </div>

            {{-- Spesifikasi Dinamis Rumah --}}
            <div id="modalKamarContainer" class="grid grid-cols-4 gap-2 text-center text-xs">
                <div class="bg-gray-100 p-2 rounded-md"><strong>K. Tidur:</strong> <span id="modalKamarTidur" class="block font-bold"></span></div>
                <div class="bg-gray-100 p-2 rounded-md"><strong>K. Mandi:</strong> <span id="modalKamarMandi" class="block font-bold"></span></div>
                <div class="bg-gray-100 p-2 rounded-md"><strong>Powder:</strong> <span id="modalPowder" class="block font-bold"></span></div>
                <div class="bg-gray-100 p-2 rounded-md"><strong>Maid:</strong> <span id="modalMaid" class="block font-bold"></span></div>
            </div>

            {{-- Spesifikasi Dinamis Infrastruktur Komersial --}}
            <div id="modalInfraContainer" class="grid grid-cols-3 gap-2 text-xs">
                <div class="bg-gray-100 p-2.5 rounded-md"><strong>Daya Listrik:</strong> <span id="modalListrik" class="block text-gray-600 mt-0.5"></span></div>
                <div class="bg-gray-100 p-2.5 rounded-md"><strong>Sumber Air:</strong> <span id="modalAir" class="block text-gray-600 mt-0.5"></span></div>
                <div class="bg-gray-100 p-2.5 rounded-md"><strong>Material Utama:</strong> <span id="modalMaterial" class="block text-gray-600 mt-0.5"></span></div>
            </div>

            <div class="grid grid-cols-2 gap-4 text-xs">
                <div><strong>Kapasitas Mobil:</strong> <span id="modalMobil" class="text-gray-500"></span> Unit</div>
                <div><strong>Jumlah Lantai:</strong> <span id="modalLantai" class="text-gray-500"></span> Lantai</div>
            </div>

            <div><strong>Catatan Lain:</strong> <span id="modalNotes" class="text-gray-500 block text-xs italic"></span></div>

            <hr class="border-gray-100">
            <div>
                <strong>Tim Karyawan Terlibat:</strong>
                <div id="modalTim" class="flex flex-wrap gap-1.5 mt-2"></div>
            </div>

            {{-- FOTO GALERI PENDUKUNG PREVIEW --}}
            <div id="modalGaleriContainer" class="hidden mt-4 border-t pt-4">
                <h5 class="font-bold text-[#3C2922] mb-3 uppercase text-xs flex items-center gap-1">
                    <i class="fa-solid fa-images text-[#C8A165]"></i> Galeri Foto Pendukung
                </h5>
                <div id="modalGaleriItems" class="grid grid-cols-2 sm:grid-cols-3 gap-3"></div>
            </div>
        </div>
        <div class="px-6 py-3 bg-gray-50 flex justify-end rounded-b-lg">
            <button onclick="closeModalProyek()" class="px-4 py-2 bg-gray-600 text-white rounded-md text-xs hover:bg-gray-700 transition">Tutup</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(function() {
        $('#proyek-table').DataTable({
            pageLength: 10,
            language: {
                search: "Cari Proyek:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ proyek",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "→",
                    previous: "←"
                }
            }
        });
        $('.dataTables_filter input').addClass('border border-gray-200 rounded-md px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-[#C8A165]/40 focus:border-[#C8A165] text-sm bg-gray-50');
        $('.dataTables_length select').addClass('border border-gray-200 rounded-md px-2 py-1 bg-gray-50 focus:outline-none');
    });

    // SCRIPT JAVASCRIPT POP-UP MODAL ENGINE
    function openModalProyek(proyek, detail, karyawan, galeri) {
        document.getElementById('modalNamaProyek').innerText = proyek.namaproyek;
        document.getElementById('modalDeskripsi').innerText = proyek.deskripsi || '-';
        document.getElementById('modalKlien').innerText = proyek.klien;
        document.getElementById('modalLokasi').innerText = proyek.lokasi;
        document.getElementById('modalTglMulai').innerText = proyek.tanggalmulai;
        document.getElementById('modalTglSelesai').innerText = proyek.tanggalselesai;

        const storageUrl = "{{ asset('storage') }}/";

        // Cover Utama
        const coverContainer = document.getElementById('modalCoverContainer');
        const coverImg = document.getElementById('modalCoverImg');
        if (proyek.gambarproyek) {
            coverImg.src = storageUrl + proyek.gambarproyek;
            coverContainer.classList.remove('hidden');
        } else {
            coverImg.src = '';
            coverContainer.classList.add('hidden');
        }

        // Video Player
        const videoContainer = document.getElementById('modalVideoContainer');
        const videoPlayer = document.getElementById('modalVideoPlayer');
        if (proyek.video) {
            videoPlayer.src = storageUrl + proyek.video;
            videoPlayer.load();
            videoContainer.classList.remove('hidden');
        } else {
            videoPlayer.src = '';
            videoContainer.classList.add('hidden');
        }

        if (detail) {
            document.getElementById('modalStyle').innerText = detail.style || '-';
            document.getElementById('modalUkuranTanah').innerText = detail.ukuran_tanah || '-';
            document.getElementById('modalLuas').innerText = detail.luas_bangunan || '-';
            document.getElementById('modalMobil').innerText = detail.jumlah_mobil || '0';
            document.getElementById('modalLantai').innerText = detail.jumlah_lantai || '0';
            document.getElementById('modalNotes').innerText = detail.keterangan_lain || 'Tidak ada catatan tambahan.';

            // Pengkondisian Tampilan Pop-up agar adaptif
            if (proyek.jenisproyek === 'Rumah') {
                document.getElementById('modalKamarContainer').style.display = 'grid';
                document.getElementById('modalInfraContainer').style.display = 'none';
                document.getElementById('modalKamarTidur').innerText = detail.jumlah_kamar_tidur || '0';
                document.getElementById('modalKamarMandi').innerText = detail.jumlah_kamar_mandi || '0';
                document.getElementById('modalPowder').innerText = detail.jumlah_powder_room || '0';
                document.getElementById('modalMaid').innerText = detail.jumlah_maid_room || '0';
            } else {
                document.getElementById('modalKamarContainer').style.display = 'none';
                document.getElementById('modalInfraContainer').style.display = 'grid';
                document.getElementById('modalListrik').innerText = detail.daya_listrik || '-';
                document.getElementById('modalAir').innerText = detail.sumber_air || '-';
                document.getElementById('modalMaterial').innerText = detail.material_utama || '-';
            }
        }

        // Render Chip Nama Karyawan
        const timBox = document.getElementById('modalTim');
        timBox.innerHTML = '';
        if (karyawan && karyawan.length > 0) {
            karyawan.forEach(k => {
                timBox.innerHTML += `<span class="bg-[#3C2922]/10 text-[#3C2922] font-semibold text-xs px-2.5 py-1 rounded-md"><i class="fa-solid fa-user-gear mr-1 text-[10px]"></i>${k.nama}</span>`;
            });
        } else {
            timBox.innerHTML = '<span class="text-gray-400 text-xs italic">Tidak ada karyawan yang ditautkan</span>';
        }

        // Render Galeri Pendukung
        const galeriContainer = document.getElementById('modalGaleriContainer');
        const galeriItemsBox = document.getElementById('modalGaleriItems');
        galeriItemsBox.innerHTML = '';
        if (galeri && galeri.length > 0) {
            galeri.forEach(g => {
                galeriItemsBox.innerHTML += `
                    <div class="border border-gray-200 p-2 bg-gray-50 flex flex-col items-center justify-between h-full rounded-md">
                        <img src="${storageUrl + g.foto}" class="w-full h-24 object-cover rounded-md mb-1">
                        <span class="text-[10px] text-gray-500 font-semibold text-center block w-full truncate" title="${g.keterangan || ''}">${g.keterangan || '-'}</span>
                    </div>
                `;
            });
            galeriContainer.classList.remove('hidden');
        } else {
            galeriContainer.classList.add('hidden');
        }

        // Lock body scroll
        document.body.classList.add('overflow-hidden');

        const modal = document.getElementById('modalDetailProyek');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.firstElementChild.classList.remove('scale-95', 'opacity-0');
            modal.firstElementChild.classList.add('scale-100', 'opacity-100');
        }, 50);
    }

    function closeModalProyek() {
        const modal = document.getElementById('modalDetailProyek');

        // Stop video
        const videoPlayer = document.getElementById('modalVideoPlayer');
        if (videoPlayer) {
            videoPlayer.pause();
            videoPlayer.src = '';
        }

        // Jalankan animasi
        if (modal.firstElementChild) {
            modal.firstElementChild.classList.remove('scale-100', 'opacity-100');
            modal.firstElementChild.classList.add('scale-95', 'opacity-0');
        }

        // Buka kembali fungsi scroll pada halaman utama
        document.body.classList.remove('overflow-hidden');

        // Sembunyikan kontainer utama modal setelah animasi selesai (200ms)
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 200);
    }
</script>
@endpush