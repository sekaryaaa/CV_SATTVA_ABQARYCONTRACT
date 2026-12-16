@extends('layouts.admin')

@section('title', 'Daftar Penghargaan - CV SATTVA')

@section('content')

<div class="flex items-center justify-between mb-8">
    <div>
        <h2 class="text-3xl font-extrabold text-[#3C2922] tracking-wide">Daftar Penghargaan</h2>
        <p class="text-sm text-gray-500 mt-1">Kelola dan tampilkan seluruh rekaman penghargaan CV SATTVA.</p>
    </div>
    <a href="{{ route('admin.tentang.penghargaan.create') }}"
        class="px-5 py-2.5 bg-[#3C2922] text-white font-bold rounded-md shadow-sm hover:bg-[#C8A165] hover:text-[#3C2922] transition duration-200 flex items-center gap-2">
        <i class="fa-solid fa-plus text-sm"></i> Tambah Penghargaan
    </a>
</div>

<div class="bg-white rounded-lg border border-gray-100 shadow-sm p-6 overflow-hidden">
    @if($penghargaan->isEmpty())
    <div class="text-center py-12 text-gray-400">
        <div class="text-5xl mb-3"><i class="fa-regular fa-folder-open"></i></div>
        <p class="font-medium">Belum ada data penghargaan terdaftar</p>
    </div>
    @else
    <div class="overflow-x-auto">
        <table id="penghargaan-table" class="min-w-full divide-y divide-gray-100">
            <thead>
                <tr class="text-left text-xs font-bold uppercase tracking-wider text-gray-400 bg-gray-50">
                    <th class="px-4 py-3 rounded-l-md">No</th>
                    <th class="px-4 py-3">Nama Penghargaan</th>
                    <th class="px-4 py-3">Tahun</th>
                    <th class="px-4 py-3">Deskripsi</th>
                    <th class="px-4 py-3">Foto</th>
                    <th class="px-4 py-3 text-center rounded-r-md">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-sm font-medium text-gray-700">
                @foreach ($penghargaan as $index => $item)
                <tr class="hover:bg-gray-50/80 transition">
                    <td class="px-4 py-4 text-gray-400">{{ $index + 1 }}</td>
                    <td class="px-4 py-4 font-bold text-[#3C2922]">{{ $item->nama }}</td>
                    <td class="px-4 py-4 text-gray-500">{{ $item->tahun }}</td>
                    <td class="px-4 py-4 text-xs max-w-xs truncate">{{ $item->deskripsi }}</td>
                    <td class="px-4 py-4">
                        @if ($item->foto && is_array($item->foto) && count($item->foto) > 0)
                        <div class="flex -space-x-2 overflow-hidden">
                            @foreach(array_slice($item->foto, 0, 3) as $f)
                            <img src="{{ asset('storage/'.$f) }}" class="inline-block h-8 w-12 object-cover rounded-md ring-2 ring-white border border-gray-100">
                            @endforeach
                            @if(count($item->foto) > 3)
                            <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-gray-200 text-xs font-bold text-gray-500 ring-2 ring-white">+{{ count($item->foto) - 3 }}</span>
                            @endif
                        </div>
                        @else
                        <span class="text-gray-400 italic text-xs">Tidak ada gambar</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-center whitespace-nowrap">
                        <div class="flex items-center justify-center gap-2">
                            {{-- DETAIL POP-UP --}}
                            <button type="button"
                                onclick="openDetailModal({{ json_encode($item) }})"
                                class="px-2.5 py-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-md text-xs font-bold transition flex items-center gap-1">
                                <i class="fa-solid fa-eye text-[10px]"></i> Detail
                            </button>

                            {{-- EDIT --}}
                            <a href="{{ route('admin.tentang.penghargaan.edit', $item->id) }}"
                                class="px-2.5 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-md text-xs font-bold transition flex items-center gap-1">
                                <i class="fa-solid fa-pen-to-square text-[10px]"></i> Edit
                            </a>

                            {{-- HAPUS --}}
                            <form action="{{ route('admin.tentang.penghargaan.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus data penghargaan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-2.5 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-md text-xs font-bold transition flex items-center gap-1">
                                    <i class="fa-solid fa-trash-can text-[10px]"></i> Hapus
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

{{-- MODAL POP-UP DETAIL --}}
<div id="detailModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-2xl rounded-lg shadow-xl border overflow-hidden transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
        <div class="px-6 py-4 bg-[#3C2922] text-white flex justify-between items-center rounded-t-lg">
            <h3 class="font-bold text-lg" id="modalTitle">Detail Penghargaan</h3>
            <button onclick="closeDetailModal()" class="text-white/70 hover:text-white text-xl font-bold">&times;</button>
        </div>
        <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto text-sm text-gray-700">
            <div class="grid grid-cols-2 gap-4">
                <div><strong>Nama Penghargaan:</strong> <span id="detailNama" class="text-gray-500 block mt-0.5"></span></div>
                <div><strong>Tahun:</strong> <span id="detailTahun" class="text-gray-500 block mt-0.5"></span></div>
            </div>
            
            <div>
                <strong class="text-[#3C2922] text-xs font-bold uppercase tracking-wider block">Deskripsi Penghargaan</strong>
                <div id="detailDeskripsi" class="text-gray-600 mt-1 whitespace-pre-line bg-gray-50 p-3 rounded-md border border-gray-100 text-xs"></div>
            </div>

            <div>
                <strong class="text-[#3C2922] text-xs font-bold uppercase tracking-wider block">Galeri Foto Sertifikat</strong>
                <div id="detailFotoGallery" class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-2"></div>
            </div>
        </div>
        <div class="px-6 py-3 bg-gray-50 flex justify-end rounded-b-lg">
            <button onclick="closeDetailModal()" class="px-4 py-2 bg-gray-600 text-white rounded-md text-xs hover:bg-gray-700 transition">Tutup</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(function() {
        $('#penghargaan-table').DataTable({
            pageLength: 10,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data"
            }
        });
    });

    function openDetailModal(item) {
        document.getElementById('detailNama').innerText = item.nama;
        document.getElementById('detailTahun').innerText = item.tahun;
        document.getElementById('detailDeskripsi').innerText = item.deskripsi;
        
        const galleryBox = document.getElementById('detailFotoGallery');
        galleryBox.innerHTML = '';
        const storageUrl = "{{ asset('storage') }}/";
        
        if (item.foto && Array.isArray(item.foto) && item.foto.length > 0) {
            item.foto.forEach(f => {
                galleryBox.innerHTML += `
                    <div class="border border-gray-200 p-1 bg-gray-50 rounded-md">
                        <img src="${storageUrl + f}" class="w-full h-24 object-cover rounded-md">
                    </div>
                `;
            });
        } else {
            galleryBox.innerHTML = '<span class="text-xs text-gray-400 italic">Tidak ada foto sertifikat terunggah</span>';
        }
        
        document.body.classList.add('overflow-hidden');
        const modal = document.getElementById('detailModal');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.firstElementChild.classList.remove('scale-95', 'opacity-0');
            modal.firstElementChild.classList.add('scale-100', 'opacity-100');
        }, 50);
    }

    function closeDetailModal() {
        const modal = document.getElementById('detailModal');
        if (modal.firstElementChild) {
            modal.firstElementChild.classList.remove('scale-100', 'opacity-100');
            modal.firstElementChild.classList.add('scale-95', 'opacity-0');
        }
        document.body.classList.remove('overflow-hidden');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 200);
    }
</script>
@endpush