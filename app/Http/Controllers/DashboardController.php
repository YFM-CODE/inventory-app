<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems    = Item::where('is_active', true)->count();
        $totalValue    = Item::where('is_active', true)->sum(DB::raw('stock_qty * buying_price'));
        $totalUsers    = User::count();
        
        // 1. PERBAIKAN: Hanya hitung transaksi sukses (approved) untuk total transaksi bulan ini
        $totalTrx      = StockMovement::whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year)
                            ->where('status', 'approved')
                            ->count();

        $lowStockItems = Item::where('is_active', true)
                            ->whereColumn('stock_qty', '<=', 'min_stock')
                            ->with('category')->get();
        $recentMovements = StockMovement::with('item', 'user')
                            ->latest()->take(8)->get();

        // 2. PERBAIKAN: Top 5 item keluar hanya mengambil dari transaksi yang sudah 'approved'
        $topItems = StockMovement::select('item_id', DB::raw('SUM(qty) as total_qty'))
            ->where('type', 'out')
            ->where('status', 'approved') // <-- Tambah filter status di sini
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->groupBy('item_id')
            ->orderByDesc('total_qty')
            ->with('item')
            ->take(5)
            ->get();

        // 3. KUNCI PERBAIKAN UTAMA: Filter grafik bulanan (Hanya menghitung status 'approved')
        $months = collect(range(5, 0))->map(function ($i) {
            $date = now()->subMonths($i);
            
            // Hitung barang masuk yang sukses
            $in   = StockMovement::where('type', 'in')
                        ->where('status', 'approved') // <-- Menyaring data 'rejected' & 'pending'
                        ->whereYear('created_at', $date->year)
                        ->whereMonth('created_at', $date->month)
                        ->sum('qty');
                        
            // Hitung barang keluar yang sukses
            $out  = StockMovement::where('type', 'out')
                        ->where('status', 'approved') // <-- Menyaring data 'rejected' & 'pending'
                        ->whereYear('created_at', $date->year)
                        ->whereMonth('created_at', $date->month)
                        ->sum('qty');
                        
            return [
                'label' => $date->format('M Y'),
                'in'    => $in,
                'out'   => $out,
            ];
        });

        // Pending approvals (staff input)
        $pendingCount = StockMovement::where('status', 'pending')->count();

        return view('dashboard.index', compact(
            'totalItems','totalValue','totalUsers','totalTrx',
            'lowStockItems','recentMovements','topItems','months','pendingCount'
        ));
    }
}