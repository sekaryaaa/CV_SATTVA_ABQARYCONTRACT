@extends('layouts.admin')

@section('title', 'Dashboard Monitoring Admin')

@section('content')
<div class="space-y-8">
    {{-- HEADER SECTION --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-[#3C2922] tracking-tight">Halaman Beranda</h1>
            <p class="text-sm text-gray-500 mt-1">Pemantauan metrik proyek, order jasa, ulasan, dan statistik interaktif.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.order.index') }}" class="px-4 py-2 bg-[#3C2922] text-[#F7F3EE] rounded-xl text-sm font-semibold hover:bg-[#C8A165] hover:text-[#3C2922] transition duration-200 shadow flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                Manajemen Pemesanan Jasa
            </a>
            <a href="{{ route('proyek.index') }}" class="px-4 py-2 bg-white text-gray-700 border border-gray-200 rounded-xl text-sm font-semibold hover:bg-gray-50 transition duration-200 shadow-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
                Manajemen Proyek
            </a>
        </div>
    </div>

    {{-- STATISTIK WIDGET --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card Proyek -->
        <div class="bg-white rounded-2xl border border-gray-150 p-6 shadow-sm hover:shadow-md transition duration-300 flex items-center gap-5">
            <div class="p-4 bg-[#F7F3EE] text-[#3C2922] rounded-xl">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Proyek</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $totalProyek }}</h3>
            </div>
        </div>

        <!-- Card Order Jasa -->
        <div class="bg-white rounded-2xl border border-gray-150 p-6 shadow-sm hover:shadow-md transition duration-300 flex items-center gap-5">
            <div class="p-4 bg-[#F7F3EE] text-[#3C2922] rounded-xl">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pemesanan Jasa</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $totalOrder }}</h3>
            </div>
        </div>

        <!-- Card Ulasan -->
        <div class="bg-white rounded-2xl border border-gray-150 p-6 shadow-sm hover:shadow-md transition duration-300 flex items-center gap-5">
            <div class="p-4 bg-[#F7F3EE] text-[#3C2922] rounded-xl">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Ulasan Proyek</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $totalKomen }}</h3>
            </div>
        </div>

        <!-- Card Like -->
        <div class="bg-white rounded-2xl border border-gray-150 p-6 shadow-sm hover:shadow-md transition duration-300 flex items-center gap-5">
            <div class="p-4 bg-[#F7F3EE] text-[#3C2922] rounded-xl">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Jumlah Like</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $totalLike }}</h3>
            </div>
        </div>
    </div>

    {{-- CHART VISUALIZATION SECTION --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Chart 1: Proyek Berdasarkan Status -->
        <div class="bg-white rounded-2xl border border-gray-150 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-bold text-[#3C2922]">Status Proyek</h3>
                <p class="text-xs text-gray-400 mt-1">Perbandingan persentase status proyek</p>
            </div>
            <div class="relative h-64 mt-4 flex items-center justify-center">
                <canvas
                    id="chartProyekStatus"
                    data-selesai="{{ $proyekSelesai }}"
                    data-berjalan="{{ $proyekBerjalan }}"
                    data-perencanaan="{{ $proyekPerencanaan }}"
                    data-mandek="{{ $proyekMandek }}">
                </canvas>
            </div>
        </div>

        <!-- Chart 2: Status Pemesanan Jasa -->
        <div class="bg-white rounded-2xl border border-gray-150 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-bold text-[#3C2922]">Status Pemesanan Jasa</h3>
                <p class="text-xs text-gray-400 mt-1">Metrik distribusi status pemesanan</p>
            </div>
            <div class="relative h-64 mt-4 flex items-center justify-center">
                <canvas
                    id="chartOrderStatus"
                    data-pending="{{ $orderPending }}"
                    data-diproses="{{ $orderDiproses }}"
                    data-selesai="{{ $orderSelesai }}">
                </canvas>
            </div>
        </div>

        <!-- Chart 3: Kategori Proyek -->
        <div class="bg-white rounded-2xl border border-gray-150 p-6 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-bold text-[#3C2922]">Kategori Proyek</h3>
                <p class="text-xs text-gray-400 mt-1">Perbandingan Konstruksi vs Desain</p>
            </div>
            <div class="relative h-64 mt-4 flex items-center justify-center">
                <canvas
                    id="chartProyekKategori"
                    data-konstruksi="{{ $proyekKontruksi }}"
                    data-desain="{{ $proyekDesain }}">
                </canvas>
            </div>
        </div>
    </div>

    {{-- RECENT ACTIVITY / LOG REPORTS --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Order Jasa Terbaru -->
        <div class="bg-white rounded-2xl border border-gray-150 p-6 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-bold text-[#3C2922]">5 Pemesanan Jasa Terbaru</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Pemesanan jasa konstruksi dan desain teranyar</p>
                </div>
                <a href="{{ route('admin.order.index') }}" class="text-xs text-[#C8A165] hover:underline font-bold">Lihat Semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600">
                    <thead>
                        <tr class="border-b text-gray-400 uppercase tracking-wider text-[10px] bg-gray-50/50">
                            <th class="p-3">Nama Klien</th>
                            <th class="p-3">Kategori</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-right">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y flex-1">
                        @forelse($recentOrders as $order)
                        <tr class="hover:bg-gray-50/40">
                            <td class="p-3 font-semibold text-gray-800">{{ $order->nama }}</td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#F7F3EE] text-[#3C2922]">
                                    {{ $order->kategori }}
                                </span>
                            </td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase
                                    {{ $order->status === 'selesai' ? 'bg-green-100 text-green-700' : ($order->status === 'diproses' ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700') }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="p-3 text-right text-gray-400">{{ $order->created_at ? $order->created_at->format('d/m/Y') : '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-4 text-center text-gray-400">Belum ada pemesanan jasa masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Ulasan Proyek Terbaru -->
        <div class="bg-white rounded-2xl border border-gray-150 p-6 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-bold text-[#3C2922]">5 Ulasan Proyek Terbaru</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Umpan balik dari klien atas hasil kerja kita</p>
                </div>
                <a href="{{ route('komen.index') }}" class="text-xs text-[#C8A165] hover:underline font-bold">Lihat Semua →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600">
                    <thead>
                        <tr class="border-b text-gray-400 uppercase tracking-wider text-[10px] bg-gray-50/50">
                            <th class="p-3">Pengirim</th>
                            <th class="p-3">Proyek</th>
                            <th class="p-3">Ulasan</th>
                            <th class="p-3 text-right">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y flex-1">
                        @forelse($recentKomen as $komen)
                        <tr class="hover:bg-gray-50/40">
                            <td class="p-3 font-semibold text-gray-800">
                                <div class="font-semibold">{{ $komen->nama }}</div>
                                <div class="text-[10px] text-gray-400 font-light truncate max-w-[150px]">{{ $komen->isi }}</div>
                            </td>
                            <td class="p-3 font-medium text-gray-700">
                                {{ $komen->proyek->namaproyek ?? '-' }}
                            </td>
                            <td class="p-3">
                                <div class="flex text-yellow-400 font-bold text-sm">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <=$komen->rating)
                                        ★
                                        @else
                                        <span class="text-gray-200">★</span>
                                        @endif
                                        @endfor
                                </div>
                            </td>
                            <td class="p-3 text-right text-gray-400">{{ $komen->created_at ? $komen->created_at->format('d/m/Y') : '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-4 text-center text-gray-400">Belum ada ulasan masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // =========================
        // GRAFIK STATUS PROYEK
        // =========================

        const ctxProyek = document.getElementById('chartProyekStatus');

        if (ctxProyek) {
            new Chart(ctxProyek, {
                type: 'doughnut',

                data: {
                    labels: [
                        'Selesai',
                        'Sedang Berjalan',
                        'Perencanaan',
                        'Mandek'
                    ],

                    datasets: [{
                        data: [
                            Number(ctxProyek.dataset.selesai),
                            Number(ctxProyek.dataset.berjalan),
                            Number(ctxProyek.dataset.perencanaan),
                            Number(ctxProyek.dataset.mandek)
                        ],

                        backgroundColor: [
                            '#10B981',
                            '#3B82F6',
                            '#F59E0B',
                            '#EF4444'
                        ],

                        borderWidth: 2
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }


        // =========================
        // GRAFIK STATUS ORDER JASA
        // =========================

        const ctxOrder = document.getElementById('chartOrderStatus');

        if (ctxOrder) {
            new Chart(ctxOrder, {
                type: 'bar',

                data: {
                    labels: [
                        'Pending',
                        'Diproses',
                        'Selesai'
                    ],

                    datasets: [{
                        label: 'Jumlah Order',

                        data: [
                            Number(ctxOrder.dataset.pending),
                            Number(ctxOrder.dataset.diproses),
                            Number(ctxOrder.dataset.selesai)
                        ],

                        backgroundColor: [
                            '#EF4444',
                            '#3B82F6',
                            '#10B981'
                        ],

                        borderWidth: 0,
                        borderRadius: 6
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    },

                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }

        // =========================
        // GRAFIK KATEGORI PROYEK
        // =========================

        const ctxKategori = document.getElementById('chartProyekKategori');

        if (ctxKategori) {
            new Chart(ctxKategori, {
                type: 'pie',

                data: {
                    labels: [
                        'Kontruksi',
                        'Desain Arsitektur'
                    ],

                    datasets: [{
                        data: [
                            Number(ctxKategori.dataset.konstruksi),
                            Number(ctxKategori.dataset.desain)
                        ],

                        backgroundColor: [
                            '#8C5B3A',
                            '#C8A165'
                        ],

                        borderWidth: 2
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }
    });
</script>

@endpush