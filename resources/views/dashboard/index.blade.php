@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Ringkasan inventaris hari ini')

@section('content')
    <div class="space-y-6">

        {{-- Stat cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <!-- Total Item -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="min-w-0">
                        <p class="text-sm text-slate-500 font-medium truncate">Total Item</p>
                        <p class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($totalItems) }}</p>
                        <p class="text-xs text-slate-400 mt-1">Item aktif</p>
                    </div>
                    <div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-box text-blue-600"></i>
                    </div>
                </div>
            </div>

            <!-- Nilai Aset -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="min-w-0">
                        <p class="text-sm text-slate-500 font-medium truncate">Nilai Aset</p>
                        <p class="text-2xl font-bold text-slate-800 mt-1">Rp {{ number_format($totalValue, 0, ',', '.') }}</p>
                        <p class="text-xs text-slate-400 mt-1">Total harga beli × stok</p>
                    </div>
                    <div class="w-11 h-11 bg-emerald-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-coins text-emerald-600"></i>
                    </div>
                </div>
            </div>

            <!-- Transaksi Bulan Ini -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="min-w-0">
                        <p class="text-sm text-slate-500 font-medium truncate">Transaksi Bulan Ini</p>
                        <p class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($totalTrx) }}</p>
                        <p class="text-xs text-slate-400 mt-1 capitalize">{{ now()->isoFormat('MMMM Y') }}</p>
                    </div>
                    <div class="w-11 h-11 bg-violet-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-arrows-rotate text-violet-600"></i>
                    </div>
                </div>
            </div>

            <!-- Stok Menipis -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <div class="flex items-start justify-between">
                    <div class="min-w-0">
                        <p class="text-sm text-slate-500 font-medium truncate">Stok Menipis</p>
                        <p
                            class="text-3xl font-bold {{ $lowStockItems->count() > 0 ? 'text-red-600' : 'text-slate-800' }} mt-1">
                            {{ $lowStockItems->count() }}
                        </p>
                        <p class="text-xs text-slate-400 mt-1">Item perlu restock</p>
                    </div>
                    <div class="w-11 h-11 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-triangle-exclamation text-red-600"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Alert Pending Approvals untuk Admin --}}
        @if ($pendingCount > 0 && auth()->user()->isAdmin())
            <div
                class="bg-amber-50 border border-amber-200 rounded-xl px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
                <div class="flex items-start gap-3">
                    <i class="fa-solid fa-clock text-amber-500 text-lg mt-0.5 flex-shrink-0"></i>
                    <div>
                        <p class="text-sm font-semibold text-amber-800">{{ $pendingCount }} transaksi menunggu persetujuan
                        </p>
                        <p class="text-xs text-amber-600">Staff telah menginput data stok yang perlu di-approve.</p>
                    </div>
                </div>
                <a href="{{ route('stock.index', ['status' => 'pending']) }}"
                    class="btn btn-primary text-xs py-1.5 self-start sm:self-auto flex-shrink-0">
                    Lihat Sekarang
                </a>
            </div>
        @endif

        {{-- Charts + Low Stock --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Chart Tren Transaksi -->
            <!-- Chart Tren Transaksi (Baru dengan Tombol Pengalih) -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm lg:col-span-2">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                    <h3 class="font-semibold text-slate-700">Tren Transaksi (6 Bulan)</h3>

                    <!-- Grup Tombol Filter Mode Tampilan (Gaya Nav-Pills Minimalis) -->
                    <div class="inline-flex p-0.5 bg-slate-100 rounded-lg text-xs font-medium border border-slate-200">
                        <button type="button" id="viewAll" onclick="switchChartMode('all')"
                            class="px-3 py-1.5 rounded-md transition-all bg-white shadow-sm text-slate-800 active">
                            Semua
                        </button>
                        <button type="button" id="viewBarOnly" onclick="switchChartMode('bar')"
                            class="px-3 py-1.5 rounded-md transition-all text-slate-500 hover:text-slate-800">
                            Balok saja
                        </button>
                        <button type="button" id="viewLineOnly" onclick="switchChartMode('line')"
                            class="px-3 py-1.5 rounded-md transition-all text-slate-500 hover:text-slate-800">
                            Garis (MA)
                        </button>
                    </div>
                </div>

                <div class="relative w-full overflow-x-auto">
                    <canvas id="trendChart" class="min-w-[400px] lg:min-w-0" height="150"></canvas>
                </div>
            </div>

            <!-- List Stok Menipis -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col">
                <h3 class="font-semibold text-slate-700 mb-4 flex items-center gap-2 flex-shrink-0">
                    <i class="fa-solid fa-triangle-exclamation text-red-500 text-sm"></i>
                    Stok Menipis
                </h3>
                <div class="flex-1 overflow-y-auto max-h-[300px] pr-1 space-y-1">
                    @forelse($lowStockItems as $item)
                        <div class="flex items-center justify-between py-2.5 border-b border-slate-100 last:border-0 gap-2">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-slate-700 truncate">{{ $item->name }}</p>
                                <p class="text-xs text-slate-400 tracking-wider">{{ $item->sku }}</p>
                            </div>
                            <span
                                class="badge {{ $item->stock_qty == 0 ? 'badge-danger' : 'badge-warning' }} flex-shrink-0">
                                {{ $item->stock_qty }} {{ $item->unit }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <i class="fa-solid fa-circle-check text-emerald-400 text-3xl mb-2"></i>
                            <p class="text-sm text-slate-400">Semua stok aman ✓</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Top items + Recent Move --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Top 5 Item Keluar -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <h3 class="font-semibold text-slate-700 mb-4">Top 5 Item Keluar Bulan Ini</h3>
                <div class="space-y-3">
                    @forelse($topItems as $i => $row)
                        <div class="flex items-center gap-3 py-1">
                            <span
                                class="w-6 h-6 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center text-xs font-bold flex-shrink-0">{{ $i + 1 }}</span>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-slate-700 truncate">{{ $row->item->name ?? '—' }}</p>
                                <div class="h-1.5 bg-slate-100 rounded-full mt-1.5 overflow-hidden">
                                    <div class="h-1.5 bg-blue-500 rounded-full transition-all duration-500"
                                        style="width:{{ $topItems->first()->total_qty > 0 ? ($row->total_qty / $topItems->first()->total_qty) * 100 : 0 }}%">
                                    </div>
                                </div>
                            </div>
                            <span
                                class="text-sm font-semibold text-slate-600 bg-slate-50 px-2 py-1 rounded flex-shrink-0">{{ $row->total_qty }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-8">Belum ada data barang keluar bulan ini.</p>
                    @endforelse
                </div>
            </div>

            <!-- Transaksi Terbaru -->
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
                <h3 class="font-semibold text-slate-700 mb-4">Transaksi Terbaru</h3>
                <div class="space-y-3 max-h-[310px] overflow-y-auto pr-1">
                    @forelse($recentMovements as $m)
                        <div class="flex items-center gap-3 py-1 border-b border-slate-50 last:border-0 last:pb-0">
                            <div
                                class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                        {{ in_array($m->type, ['in', 'return_in']) ? 'bg-emerald-50' : 'bg-red-50' }}">
                                <i
                                    class="fa-solid {{ in_array($m->type, ['in', 'return_in']) ? 'fa-arrow-down text-emerald-600' : 'fa-arrow-up text-red-600' }} text-xs"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-slate-700 truncate">{{ $m->item->name ?? '—' }}</p>
                                <p class="text-xs text-slate-400 truncate">{{ $m->user->name ?? 'System' }} ·
                                    {{ $m->created_at->diffForHumans() }}</p>
                            </div>
                            <span
                                class="text-sm font-bold flex-shrink-0 {{ in_array($m->type, ['in', 'return_in']) ? 'text-emerald-600' : 'text-red-600' }}">
                                {{ in_array($m->type, ['in', 'return_in']) ? '+' : '-' }}{{ number_format($m->qty) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-8">Belum ada riwayat transaksi.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
<script>
// Deklarasikan variabel grafik secara global
let trendChartInstance = null;

function switchChartMode(mode) {
    if (!trendChartInstance) return;

    const datasets = trendChartInstance.data.datasets;

    // Ambil element button kontrol
    const btnAll = document.getElementById('viewAll');
    const btnBar = document.getElementById('viewBarOnly');
    const btnLine = document.getElementById('viewLineOnly');
    const buttons = [btnAll, btnBar, btnLine];

    // Reset semua style tombol ke kondisi tidak aktif (transparent/slate-500)
    buttons.forEach(btn => {
        if(btn) {
            btn.classList.remove('bg-white', 'shadow-sm', 'text-slate-800', 'active');
            btn.classList.add('text-slate-500', 'hover:text-slate-800');
        }
    });

    // Terapkan logika visibilitas chart data dan aktifkan tombol yang ditekan
    if (mode === 'all') {
        datasets[0].hidden = false; // MA Masuk
        datasets[1].hidden = false; // MA Keluar
        datasets[2].hidden = false; // Bar Masuk
        datasets[3].hidden = false; // Bar Keluar
        
        btnAll.classList.add('bg-white', 'shadow-sm', 'text-slate-800', 'active');
        btnAll.classList.remove('text-slate-500', 'hover:text-slate-800');
    } else if (mode === 'bar') {
        datasets[0].hidden = true;
        datasets[1].hidden = true;
        datasets[2].hidden = false;
        datasets[3].hidden = false;
        
        btnBar.classList.add('bg-white', 'shadow-sm', 'text-slate-800', 'active');
        btnBar.classList.remove('text-slate-500', 'hover:text-slate-800');
    } else if (mode === 'line') {
        datasets[0].hidden = false;
        datasets[1].hidden = false;
        datasets[2].hidden = true;
        datasets[3].hidden = true;
        
        btnLine.classList.add('bg-white', 'shadow-sm', 'text-slate-800', 'active');
        btnLine.classList.remove('text-slate-500', 'hover:text-slate-800');
    }

    // Refresh chart dengan efek animasi bawaan Chart.js
    trendChartInstance.update();
}

document.addEventListener('DOMContentLoaded', function () {
    const months = @json($months);
    const ctx = document.getElementById('trendChart');
    
    if (ctx) {
        const dataMasuk = months.map(m => m.in);
        const dataKeluar = months.map(m => m.out);

        function calculateMA(data, period = 3) {
            let maData = [];
            for (let i = 0; i < data.length; i++) {
                if (i < period - 1) {
                    maData.push(null); 
                } else {
                    let sum = 0;
                    for (let j = 0; j < period; j++) {
                        sum += data[i - j];
                    }
                    maData.push(Number((sum / period).toFixed(2)));
                }
            }
            return maData;
        }

        const maMasuk = calculateMA(dataMasuk, 3);
        const maKeluar = calculateMA(dataKeluar, 3);

        trendChartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: months.map(m => m.label),
                datasets: [
                    {
                        type: 'line',
                        label: 'MA Masuk',
                        data: maMasuk,
                        borderColor: '#059669',
                        borderWidth: 2.5,
                        pointRadius: 2,
                        tension: 0.3,
                        fill: false
                    },
                    {
                        type: 'line',
                        label: 'MA Keluar',
                        data: maKeluar,
                        borderColor: '#dc2626',
                        borderWidth: 2.5,
                        pointRadius: 2,
                        tension: 0.3,
                        fill: false
                    },
                    { 
                        type: 'bar',
                        label: 'Masuk', 
                        data: dataMasuk, 
                        backgroundColor: '#10b981', 
                        borderRadius: 4,
                        barPercentage: 0.7
                    },
                    { 
                        type: 'bar',
                        label: 'Keluar', 
                        data: dataKeluar, 
                        backgroundColor: '#ef4444', 
                        borderRadius: 4,
                        barPercentage: 0.7
                    },
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { 
                        position: 'top',
                        labels: { boxWidth: 12, font: { size: 12 } }
                    } 
                },
                scales: { 
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' } }, 
                    x: { grid: { display: false } } 
                }
            }
        });
    }
});
</script>
@endpush