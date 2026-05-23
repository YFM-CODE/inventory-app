<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Category;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StockMovementExport;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // 1. Inisialisasi query dasar
        $query = StockMovement::with(['item.category', 'user'])->where('status', 'approved');

        // 2. Terapkan filter yang konsisten (sesuai request form blade: category_id, date_from, date_to)
        if ($request->filled('category_id')) {
            $query->whereHas('item', fn($q) => $q->where('category_id', $request->category_id));
        }
        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // 3. Hitung Ringkasan Kartu Metrik (Berdasarkan volume qty fisik seperti teks di Blade Anda)
        // Proses clone yang benar dilakukan langsung pada objek $query
        $summary = [
            'total_in'         => (clone $query)->whereIn('type', ['in', 'return_in'])->sum('qty'),
            'total_out'        => (clone $query)->whereIn('type', ['out', 'return_out'])->sum('qty'),
            'total_adjustment' => (clone $query)->where('type', 'adjustment')->sum('qty'),
        ];

        // Jika Anda tetap butuh nominal P&L rupiahnya (qty * price), silakan gunakan ini:
        $totalInNominal  = (clone $query)->where('type', 'in')->sum(DB::raw('qty * price'));
        $totalOutNominal = (clone $query)->where('type', 'out')->sum(DB::raw('qty * price'));

        // 4. Ambil data dengan pagination agar aplikasi tidak crash saat data berjumlah jutaan
        $movements = $query->latest('transaction_date')->paginate(20)->withQueryString();

        // 5. Data master pendukung halaman laporan
        $categories = Category::orderBy('name')->get();
        $auditLogs  = AuditLog::with('user')->latest()->take(20)->get();

        return view('reports.index', compact('movements', 'summary', 'categories', 'auditLogs', 'totalInNominal', 'totalOutNominal'));
    }

    public function exportExcel(Request $request)
    {
        // Pastikan StockMovementExport Anda juga membaca $request->category_id secara tepat
        return Excel::download(new StockMovementExport($request->all()), 'laporan-stok-' . date('Ymd') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        // Menjaga agar filter PDF 100% sama dengan filter yang ada di halaman web (Kategori diikutkan)
        $movements = StockMovement::with(['item.category', 'user'])
            ->where('status', 'approved')
            ->when($request->category_id, fn($q) => $q->whereHas('item', fn($item) => $item->where('category_id', $request->category_id)))
            ->when($request->date_from, fn($q) => $q->whereDate('transaction_date', '>=', $request->date_from))
            ->when($request->date_to, fn($q) => $q->whereDate('transaction_date', '<=', $request->date_to))
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->latest('transaction_date')
            ->get();

        $pdf = Pdf::loadView('reports.pdf', compact('movements'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-stok-' . date('Ymd') . '.pdf');
    }
}