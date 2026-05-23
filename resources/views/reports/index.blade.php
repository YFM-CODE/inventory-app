@extends('layouts.app')
@section('title', 'Laporan Pergerakan Stok')
@section('page-title', 'Laporan Pergerakan Stok')
@section('breadcrumb', 'Inventaris › Laporan')

@section('content')
    <div class="space-y-6">
        {{-- Panel Filter & Aksi Cetak --}}
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm print:hidden">
            <form method="GET" class="flex flex-wrap gap-4 items-end">
                <div class="w-52">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Kategori
                        Item</label>
                    <select name="category_id"
                        class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="w-44">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Dari
                        Tanggal</label>
                    <input type="date" name="date_from" value="{{ request('date_from', date('Y-m-01')) }}"
                        class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                </div>

                <div class="w-44">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Sampai
                        Tanggal</label>
                    <input type="date" name="date_to" value="{{ request('date_to', date('Y-m-d')) }}"
                        class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="h-9 px-4 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold transition-colors shadow-sm flex items-center gap-2">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i> Filter
                    </button>
                    <a href="{{ route('reports.index') }}"
                        class="h-9 px-3.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-sm font-medium transition-colors flex items-center justify-center border border-slate-200">
                        Reset
                    </a>
                </div>

                <div class="ml-auto flex gap-2">
                    <button type="button" onclick="window.print()"
                        class="h-9 px-4 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-sm font-semibold transition-colors flex items-center gap-2 shadow-sm">
                        <i class="fa-solid fa-print text-xs"></i> Cetak Laporan
                    </button>
                </div>
            </form>
        </div>

        {{-- Header Dokumen Saat Dicetak --}}
        <div class="hidden print:block border-b-2 border-slate-800 pb-4 mb-6">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">STOKPRO INVENTORY</h1>
                    <p class="text-xs text-slate-500 mt-1">Sistem Manajemen Perudangan & Logistik Komprehensif</p>
                </div>
                <div class="text-right text-xs text-slate-500 leading-relaxed">
                    <p class="font-bold text-slate-800">Laporan Aktivitas Mutasi Stok</p>
                    <p>Periode: {{ \Carbon\Carbon::parse(request('date_from', date('Y-m-01')))->format('d M Y') }} s/d
                        {{ \Carbon\Carbon::parse(request('date_to', date('Y-m-d')))->format('d M Y') }}</p>
                    <p>Dicetak oleh: {{ auth()->user()->name }} ({{ date('d/m/Y H:i') }})</p>
                </div>
            </div>
        </div>

        {{-- Ringkasan Akumulasi Kartu Metrik --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4">
                <div
                    class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100 flex-shrink-0">
                    <i class="fa-solid fa-arrow-turn-down text-sm"></i>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Barang
                        Masuk</span>
                    <span class="text-xl font-bold text-slate-800">{{ number_format($summary['total_in'] ?? 0) }}</span>
                    <span class="text-xs text-slate-400 block mt-0.5">Item (In / Return In)</span>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4">
                <div
                    class="w-10 h-10 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center border border-rose-100 flex-shrink-0">
                    <i class="fa-solid fa-arrow-turn-up text-sm"></i>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Barang
                        Keluar</span>
                    <span class="text-xl font-bold text-slate-800">{{ number_format($summary['total_out'] ?? 0) }}</span>
                    <span class="text-xs text-slate-400 block mt-0.5">Item (Out / Return Out)</span>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4">
                <div
                    class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100 flex-shrink-0">
                    <i class="fa-solid fa-sliders text-sm"></i>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total
                        Penyesuaian</span>
                    <span
                        class="text-xl font-bold text-slate-800">{{ number_format($summary['total_adjustment'] ?? 0) }}</span>
                    <span class="text-xs text-slate-400 block mt-0.5">Aktivitas Stock Opname</span>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4">
                <div
                    class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100 flex-shrink-0">
                    <i class="fa-solid fa-receipt text-sm"></i>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Frekuensi
                        Transaksi</span>
                    <span class="text-xl font-bold text-slate-800">{{ number_format($movements->count()) }}</span>
                    <span class="text-xs text-slate-400 block mt-0.5">Log Pergerakan Terkumpul</span>
                </div>
            </div>
        </div>

        {{-- Tabel Utama Laporan --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr
                            class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-400 uppercase tracking-wider">
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">No. Referensi</th>
                            <th class="px-4 py-3">SKU / Nama Item</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3 text-center">Tipe</th>
                            <th class="px-4 py-3 text-right">Qty</th>
                            <th class="px-4 py-3 text-right">Awal</th>
                            <th class="px-4 py-3 text-right">Akhir</th>
                            <th class="px-4 py-3">Pihak Kedua</th>
                            <th class="px-4 py-3">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($movements as $m)
                            <tr class="hover:bg-slate-50/80 transition-colors break-inside-avoid">
                                <!-- Tanggal -->
                                <td class="px-4 py-3 text-xs font-medium text-slate-600 whitespace-nowrap">
                                    {{ $m->transaction_date->format('d/m/Y') }}
                                </td>

                                <!-- No Referensi -->
                                <td class="px-4 py-3 font-mono text-xs text-slate-500 whitespace-nowrap">
                                    {{ $m->reference_no }}
                                </td>

                                <!-- Item Identitas -->
                                <td class="px-4 py-3">
                                    <span
                                        class="block font-bold text-slate-800 leading-snug">{{ $m->item->name ?? '—' }}</span>
                                    <span
                                        class="block font-mono text-[10px] text-slate-400 font-semibold tracking-wide uppercase">{{ $m->item->sku ?? '—' }}</span>
                                </td>

                                <!-- Kategori -->
                                <td class="px-4 py-3 text-xs text-slate-500 font-medium whitespace-nowrap">
                                    {{ $m->item->category->name ?? '—' }}
                                </td>

                                <!-- Tipe Badge -->
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    @php
                                        $labels = [
                                            'in' => 'Masuk',
                                            'out' => 'Keluar',
                                            'adjustment' => 'Adjust',
                                            'return_in' => 'Retur In',
                                            'return_out' => 'Retur Out',
                                        ];
                                    @endphp
                                    <span
                                        class="text-xs font-bold px-1.5 py-0.5 rounded {{ in_array($m->type, ['in', 'return_in']) ? 'text-emerald-700 bg-emerald-50' : 'text-rose-700 bg-rose-50' }}">
                                        {{ $labels[$m->type] ?? $m->type }}
                                    </span>
                                </td>

                                <!-- Kuantitas Perubahan -->
                                <td
                                    class="px-4 py-3 text-right font-bold whitespace-nowrap {{ in_array($m->type, ['in', 'return_in']) ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ in_array($m->type, ['in', 'return_in']) ? '+' : '-' }}{{ number_format($m->qty) }}
                                </td>

                                <!-- Log Angka Sebelum & Sesudah -->
                                <td class="px-4 py-3 text-right text-slate-400 whitespace-nowrap text-xs">
                                    {{ number_format($m->stock_before) }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-700 whitespace-nowrap">
                                    {{ number_format($m->stock_after) }}</td>

                                <!-- Supplier/Customer -->
                                <td class="px-4 py-3 text-xs text-slate-600 font-medium truncate max-w-[140px]"
                                    title="{{ $m->supplier ?? ($m->customer ?? '—') }}">
                                    {{ $m->supplier ?? ($m->customer ?? '—') }}
                                </td>

                                <!-- Operator -->
                                <td class="px-4 py-3 text-xs text-slate-500 font-medium whitespace-nowrap">
                                    {{ $m->user->name ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-4 py-16 text-center text-slate-400">
                                    <i class="fa-solid fa-rectangle-list text-4xl text-slate-200 mb-3 block"></i>
                                    <p class="text-sm font-semibold text-slate-600 mb-0.5">Tidak Ada Data Aktivitas</p>
                                    <p class="text-xs text-slate-400">Silakan sesuaikan parameter tanggal filter laporan
                                        Anda.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Aturan Gaya Kustom Khusus Mode Cetak Media Kertas --}}
    <style>
        @media print {
            body {
                background-color: #ffffff;
                color: #000000;
            }

            .bg-white {
                border: none !important;
                box-shadow: none !important;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            thead {
                display: table-header-group;
            }
        }
    </style>
@endsection
