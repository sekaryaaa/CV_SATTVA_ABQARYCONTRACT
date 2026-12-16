<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\order; // Memanggil model order
use App\Exports\OrderJasaExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = order::query();

        // 1. Filter rentang tanggal
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('created_at', [
                $request->tanggal_mulai . ' 00:00:00',
                $request->tanggal_selesai . ' 23:59:59'
            ]);
        }

        // 2. Mengurutkan berdasarkan prioritas: High -> Medium -> Low, kemudian created_at ASC (FIFO)
        $orders = $query->orderByRaw("CASE tingkat_urgensi WHEN 'High' THEN 1 WHEN 'Medium' THEN 2 WHEN 'Low' THEN 3 ELSE 4 END ASC")
                        ->orderBy('created_at', 'asc')
                        ->get();

        // 3. Hitung statistik untuk Ringkasan Widget Cards di halaman Order Jasa
        $totalOrder   = order::count();
        $totalPending  = order::where('status', 'pending')->count();
        $totalDiproses = order::where('status', 'diproses')->count();
        $totalSelesai  = order::where('status', 'selesai')->count();

        return view('admin.order.index', compact(
            'orders',
            'totalOrder',
            'totalPending',
            'totalDiproses',
            'totalSelesai'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai'
        ]);

        $order = order::findOrFail($id);
        $order->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status order diperbarui');
    }

    public function destroy($id)
    {
        $order = order::findOrFail($id);
        $order->delete();

        return back()->with('success', 'Order dihapus');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new OrderJasaExport($request->tanggal_mulai, $request->tanggal_selesai), 'daftar-order-jasa-' . date('Y-m-d') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = order::query();

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('created_at', [
                $request->tanggal_mulai . ' 00:00:00',
                $request->tanggal_selesai . ' 23:59:59'
            ]);
        }

        $orders = $query->orderByRaw("CASE tingkat_urgensi WHEN 'High' THEN 1 WHEN 'Medium' THEN 2 WHEN 'Low' THEN 3 ELSE 4 END ASC")
                        ->orderBy('created_at', 'asc')
                        ->get();

        $pdf = Pdf::loadView('admin.order.pdf', compact('orders'));
        return $pdf->stream('laporan-order-jasa-' . date('Y-m-d') . '.pdf');
    }
}
