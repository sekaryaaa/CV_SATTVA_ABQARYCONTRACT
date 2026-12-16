@extends('layouts.admin')

@section('title', 'Order Jasa - CV SATTVA')

@section('content')
<div class="container mx-auto px-4 py-6">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between pb-6 mb-8 border-b border-gray-100 gap-4">
        <div>
            <h2 class="text-3xl font-extrabold text-[#3C2922] tracking-wide">Daftar Pemesanan Jasa</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola dan pantau seluruh permintaan desain & konstruksi klien masuk.</p>
        </div>

        {{-- TOMBOL EXPORT ELEGAN --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.order.export.excel', request()->query()) }}"
                class="flex items-center gap-2 px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-md text-sm font-bold shadow-md shadow-emerald-700/10 transition-all duration-200">
                <i class="fa-solid fa-file-excel text-base"></i> Ekspor Excel
            </a>
            <a href="{{ route('admin.order.export.pdf', request()->query()) }}"
                class="flex items-center gap-2 px-4 py-2.5 bg-rose-700 hover:bg-rose-800 text-white rounded-md text-sm font-bold shadow-md shadow-rose-700/10 transition-all duration-200"
                target="_blank">
                <i class="fa-solid fa-file-pdf text-base"></i> Ekspor PDF
            </a>
        </div>
    </div>

    {{-- FORM FILTER TANGGAL --}}
    <div class="bg-white p-5 rounded-lg border border-gray-100 shadow-sm mb-8">
        <form action="{{ route('admin.order.index') }}" method="GET" class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 flex-1">
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 mb-1.5">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="w-full border border-gray-200 rounded-md px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#C8A165]/50 focus:border-[#C8A165] bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 mb-1.5">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="w-full border border-gray-200 rounded-md px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#C8A165]/50 focus:border-[#C8A165] bg-gray-50">
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-5 py-2 bg-[#3C2922] hover:bg-[#C8A165] text-white hover:text-[#3C2922] rounded-md text-sm font-bold shadow-sm transition duration-200 flex items-center gap-1.5 h-[42px]">
                    <i class="fa-solid fa-filter"></i> Saring Data
                </button>
                @if(request()->filled('tanggal_mulai') || request()->filled('tanggal_selesai'))
                <a href="{{ route('admin.order.index') }}" class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-md text-sm font-bold transition duration-200 flex items-center justify-center h-[42px]">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-6 rounded-lg border border-gray-100 shadow-sm flex items-center justify-between relative overflow-hidden group">
            <div class="absolute top-0 left-0 bottom-0 w-1.5 bg-[#3C2922]"></div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total Pemesanan</p>
                <h3 class="text-3xl font-black text-[#3C2922] mt-1">{{ $totalOrder }}</h3>
            </div>
            <div class="w-12 h-12 bg-[#3C2922]/5 rounded-md flex items-center justify-center text-[#3C2922] text-xl transition-all group-hover:scale-110">
                <i class="fa-solid fa-folder-open"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg border border-gray-100 shadow-sm flex items-center justify-between relative overflow-hidden group">
            <div class="absolute top-0 left-0 bottom-0 w-1.5 bg-[#C8A165]"></div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Pemesanan Pending</p>
                <h3 class="text-3xl font-black text-[#C8A165] mt-1">{{ $totalPending }}</h3>
            </div>
            <div class="w-12 h-12 bg-[#C8A165]/10 rounded-md flex items-center justify-center text-[#C8A165] text-xl transition-all group-hover:scale-110">
                <i class="fa-solid fa-clock-history fa-spin-pulse"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg border border-gray-100 shadow-sm flex items-center justify-between relative overflow-hidden group">
            <div class="absolute top-0 left-0 bottom-0 w-1.5 bg-blue-600"></div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Sedang Diproses</p>
                <h3 class="text-3xl font-black text-blue-600 mt-1">{{ $totalDiproses }}</h3>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-md flex items-center justify-center text-blue-600 text-xl transition-all group-hover:scale-110">
                <i class="fa-solid fa-compass-drafting fa-spin"></i>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg border border-gray-100 shadow-sm flex items-center justify-between relative overflow-hidden group">
            <div class="absolute top-0 left-0 bottom-0 w-1.5 bg-emerald-600"></div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Pemesanan Selesai</p>
                <h3 class="text-3xl font-black text-emerald-600 mt-1">{{ $totalSelesai }}</h3>
            </div>
            <div class="w-12 h-12 bg-emerald-50 rounded-md flex items-center justify-center text-emerald-600 text-xl transition-all group-hover:scale-110">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table id="order-table" class="min-w-full divide-y divide-gray-100 text-sm">
                <thead>
                    <tr class="text-left text-xs font-bold text-[#3C2922] uppercase tracking-wider bg-[#F7F3EE]">
                        <th class="p-4 rounded-l-md">No</th>
                        <th class="p-4">Nama Lengkap / Kontak</th>
                        <th class="p-4">Kategori</th>
                        <th class="p-4">Jenis Proyek</th>
                        <th class="p-4">Urgensi</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Tanggal Masuk</th>
                        <th class="p-4 text-center rounded-r-md">Aksi</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-50 text-gray-700">
                    @foreach ($orders as $order)
                    <tr class="hover:bg-gray-50/70 transition duration-150">
                        <td class="p-4 font-bold text-gray-400">{{ $loop->iteration }}</td>
                        <td class="p-4">
                            <div class="font-bold text-[#3C2922] text-base">{{ $order->nama }}</div>
                            <div class="text-xs text-gray-400 font-medium mt-0.5 flex items-center gap-1">
                                <i class="fa-regular fa-envelope text-gray-300"></i> {{ $order->email }}
                            </div>
                        </td>
                        <td class="p-4">
                            <span class="px-3 py-1 bg-gray-100 text-gray-800 text-xs font-bold rounded-md border border-gray-200/60 shadow-sm">
                                {{ $order->kategori }}
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="font-semibold text-gray-800 flex items-center gap-1.5">
                                <i class="fa-solid fa-pencil-ruler text-xs text-[#C8A165]"></i> {{ $order->jenis }}
                            </div>
                        </td>

                        <td class="p-4">
                            @if(($order->tingkat_urgensi ?? 'Low') === 'High')
                            <span class="px-2.5 py-1 bg-red-100 text-red-800 text-xs font-extrabold rounded-md border border-red-200 shadow-sm flex items-center gap-1 w-fit">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-600 animate-ping"></span> Sangat Mendesak
                            </span>
                            @elseif(($order->tingkat_urgensi ?? 'Low') === 'Medium')
                            <span class="px-2.5 py-1 bg-amber-100 text-amber-800 text-xs font-extrabold rounded-md border border-amber-200 shadow-sm flex items-center gap-1 w-fit">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Penting
                            </span>
                            @else
                            <span class="px-2.5 py-1 bg-blue-50 text-blue-800 text-xs font-extrabold rounded-md border border-blue-200 shadow-sm flex items-center gap-1 w-fit">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Biasa
                            </span>
                            @endif
                        </td>

                        <td class="p-4">
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold tracking-wide shadow-sm
                                @if($order->status == 'pending') bg-amber-100 text-amber-800 border border-amber-200
                                @elseif($order->status == 'diproses') bg-blue-100 text-blue-800 border border-blue-200
                                @else bg-emerald-100 text-emerald-800 border border-emerald-200 @endif">
                                <span class="w-1.5 h-1.5 rounded-full 
                                    @if($order->status == 'pending') bg-amber-500
                                    @elseif($order->status == 'diproses') bg-blue-500
                                    @else bg-emerald-500 @endif animate-pulse"></span>
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>

                        <td class="p-4 whitespace-nowrap text-gray-500 font-medium">
                            {{ $order->created_at->format('d M Y') }}
                        </td>

                        <td class="p-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2">
                                @php
                                $nomorHp = $order->notelepon;
                                if (str_starts_with($nomorHp, '0')) {
                                $nomorHp = '62' . substr($nomorHp, 1);
                                }
                                $pesanWa = rawurlencode("Halo Kak " . $order->nama . ", kami dari tim admin CV SATTVA ingin menindaklanjuti pengajuan proyek " . $order->jenis . " Anda.");
                                @endphp

                                {{-- WHATSAPP --}}
                                <a href="https://wa.me/{{ $nomorHp }}?text={{ $pesanWa }}"
                                    target="_blank"
                                    class="px-2.5 py-1.5 bg-green-50 text-green-600 hover:bg-green-600 hover:text-white rounded-md text-xs font-bold transition flex items-center gap-1"
                                    title="Hubungi Klien via WhatsApp">
                                    <i class="fa-brands fa-whatsapp text-sm"></i> WA
                                </a>

                                {{-- DETAIL POP-UP --}}
                                <button type="button"
                                    onclick="openDetailModal('{{ $order->nama }}', '{{ $order->email }}', '{{ $order->notelepon }}', '{{ $order->kategori }}', '{{ $order->jenis }}', '{{ ucfirst($order->status) }}', '{{ $order->created_at->format('d M Y H:i') }}', '{{ $order->tingkat_urgensi ?? 'Low' }}')"
                                    class="px-2.5 py-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-md text-xs font-bold transition flex items-center gap-1"
                                    title="Lihat Detail Lengkap">
                                    <i class="fa-solid fa-eye text-[10px]"></i> Detail
                                </button>

                                {{-- STATUS DROPDOWN UPDATE --}}
                                <form action="{{ route('admin.order.status', $order->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" onchange="this.form.submit()" class="text-xs border border-gray-200 rounded-md px-2 py-1.5 bg-gray-50 font-bold text-gray-600 focus:outline-none focus:ring-2 focus:ring-[#C8A165]/50 focus:border-[#C8A165] transition shadow-sm cursor-pointer">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                </form>

                                {{-- HAPUS --}}
                                <form action="{{ route('admin.order.destroy', $order->id) }}"
                                    method="POST"
                                    class="inline-block"
                                    onsubmit="return confirm('Hapus permanent order milik {{ $order->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-2.5 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white rounded-md text-xs font-bold transition flex items-center gap-1">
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
    </div>
</div>

<div id="detailModal" class="fixed inset-0 bg-[#3C2922]/40 backdrop-blur-sm z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
    <div class="bg-white rounded-lg max-w-md w-full p-6 shadow-2xl border border-gray-100 transform scale-95 transition-transform duration-300 relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-2 bg-[#C8A165]"></div>

        <div class="flex justify-between items-center border-b border-gray-100 pb-4 mb-5">
            <h3 class="text-xl font-black text-[#3C2922] flex items-center gap-2">
                <i class="fa-solid fa-receipt text-[#C8A165]"></i> Detail Lembar Pemesanan
            </h3>
            <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 text-2xl font-semibold">&times;</button>
        </div>

        <div class="space-y-4 text-sm">
            <div class="bg-[#F7F3EE] p-4 rounded-md border border-[#C8A165]/10">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-widest block mb-0.5">Nama Klien</span>
                <span class="text-base font-extrabold text-[#3C2922]" id="m-nama"></span>
            </div>

            <div class="grid grid-cols-3 gap-2">
                <div class="bg-gray-50 p-2.5 rounded-md border border-gray-100">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Kategori</span>
                    <span class="font-bold text-gray-700 text-xs" id="m-kategori"></span>
                </div>
                <div class="bg-gray-50 p-2.5 rounded-md border border-gray-100">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Jenis</span>
                    <span class="font-bold text-gray-700 text-xs" id="m-jenis"></span>
                </div>
                <div class="bg-gray-50 p-2.5 rounded-md border border-gray-100">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Urgensi</span>
                    <span class="font-bold text-gray-700 text-xs" id="m-urgensi"></span>
                </div>
            </div>

            <div class="space-y-2.5 px-1 pt-1">
                <div class="flex justify-between"><span class="text-gray-400 font-medium">Email:</span> <span class="font-semibold text-gray-700" id="m-email"></span></div>
                <div class="flex justify-between"><span class="text-gray-400 font-medium">No. Telepon/WA:</span> <span class="font-semibold text-gray-700" id="m-wa"></span></div>
                <div class="flex justify-between items-center"><span class="text-gray-400 font-medium">Status Pekerjaan:</span> <span class="px-2.5 py-0.5 rounded-full text-xs font-black" id="m-status"></span></div>
                <div class="flex justify-between"><span class="text-gray-400 font-medium">Dibuat Pada:</span> <span class="font-semibold text-gray-500" id="m-tanggal"></span></div>
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-gray-100 flex justify-end">
            <button onclick="closeDetailModal()" class="px-5 py-2.5 bg-[#3C2922] hover:bg-[#C8A165] text-[#F7F3EE] hover:text-[#3C2922] text-xs font-bold rounded-md shadow transition duration-200">
                Tutup Dokumen
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(function() {
        // Inisialisasi DataTables + Custom styling pencarian agar serasi
        $('#order-table').DataTable({
            pageLength: 10,
            responsive: true,
            "order": [] // Mempertahankan urutan DESC dari Controller
        });

        // Mempercantik input pencarian bawaan datatable agar melengkung indah
        $('.dataTables_filter input').addClass('border border-gray-200 rounded-md px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-[#C8A165]/40 focus:border-[#C8A165] text-sm bg-gray-50');
        $('.dataTables_length select').addClass('border border-gray-200 rounded-md px-2 py-1 bg-gray-50 focus:outline-none');
    });

    // Operasional Modal Animasi
    function openDetailModal(nama, email, wa, kategori, jenis, status, tanggal, urgensi) {
        document.getElementById('m-nama').innerText = nama;
        document.getElementById('m-email').innerText = email;
        document.getElementById('m-wa').innerText = wa;
        document.getElementById('m-kategori').innerText = kategori;
        document.getElementById('m-jenis').innerText = jenis;
        document.getElementById('m-urgensi').innerText = urgensi || 'Low';

        const statusEl = document.getElementById('m-status');
        statusEl.innerText = status;

        // Atur warna status di dalam modal agar sinkron
        statusEl.className = "px-2.5 py-0.5 rounded-full text-xs font-black";
        if (status.toLowerCase() === 'pending') statusEl.classList.add('bg-amber-100', 'text-amber-800');
        else if (status.toLowerCase() === 'diproses') statusEl.classList.add('bg-blue-100', 'text-blue-800');
        else statusEl.classList.add('bg-emerald-100', 'text-emerald-800');

        document.getElementById('m-tanggal').innerText = tanggal;

        document.body.classList.add('overflow-hidden');
        const modal = document.getElementById('detailModal');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            modal.querySelector('div').classList.remove('scale-95');
        }, 10);
    }

    function closeDetailModal() {
        const modal = document.getElementById('detailModal');
        modal.classList.add('opacity-0');
        modal.querySelector('div').classList.add('scale-95');
        document.body.classList.remove('overflow-hidden');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }
</script>
@endpush