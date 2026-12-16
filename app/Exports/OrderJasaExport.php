<?php

namespace App\Exports;

use App\Models\order; // Menggunakan model order Anda
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OrderJasaExport implements FromCollection, WithHeadings, WithMapping
{
    protected $tanggalMulai;
    protected $tanggalSelesai;

    public function __construct($tanggalMulai = null, $tanggalSelesai = null)
    {
        $this->tanggalMulai = $tanggalMulai;
        $this->tanggalSelesai = $tanggalSelesai;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = order::query();

        if (!empty($this->tanggalMulai) && !empty($this->tanggalSelesai)) {
            $query->whereBetween('created_at', [
                $this->tanggalMulai . ' 00:00:00',
                $this->tanggalSelesai . ' 23:59:59'
            ]);
        }

        // Urutkan berdasarkan prioritas: High -> Medium -> Low, kemudian created_at ASC (FIFO)
        return $query->orderByRaw("CASE tingkat_urgensi WHEN 'High' THEN 1 WHEN 'Medium' THEN 2 WHEN 'Low' THEN 3 ELSE 4 END ASC")
                     ->orderBy('created_at', 'asc')
                     ->get();
    }

    /**
     * Mengatur Judul Kolom Excel
     */
    public function headings(): array
    {
        return [
            'No',
            'Nama Lengkap',
            'Email',
            'Kategori Proyek',
            'Jenis Proyek',
            'Tingkat Urgensi',
            'Status',
            'Tanggal Order'
        ];
    }

    /**
     * Memetakan data dari database ke kolom Excel
     */
    private $rowNumber = 0;
    public function map($order): array
    {
        return [
            ++$this->rowNumber,
            $order->nama,
            $order->email,
            $order->kategori,
            $order->jenis,
            $order->tingkat_urgensi ?? 'Low',
            ucfirst($order->status),
            $order->created_at ? $order->created_at->format('d-m-Y') : '-'
        ];
    }
}
