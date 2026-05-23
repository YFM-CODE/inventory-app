@extends('layouts.app')
@section('title', 'Pergerakan Stok')
@section('page-title', 'Pergerakan Stok')
@section('breadcrumb', 'Riwayat stock in/out')

@section('content')
<div class="space-y-4">

@if($pendingCount > 0 && auth()->user()->isAdmin())
<div class="bg-amber-50 border border-amber-200 rounded-xl px-5 py-3 flex items-center gap-3 shadow-sm animate-pulse">
    <i class="fa-solid fa-clock text-amber-500 text-lg"></i>
    <p class="text-sm text-amber-800 font-semibold">{{ $pendingCount }} transaksi menunggu persetujuan Anda</p>
</div>
@endif

{{-- Filter Panel --}}
<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
    <form method="GET" class="flex flex-wrap gap-4 items-end">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Cari Item</label>
            <input name="search" value="{{ request('search') }}" 
                   class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700 placeholder:text-slate-400" 
                   placeholder="Nama atau SKU item...">
        </div>
        
        <div class="w-40">
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Tipe Mutasi</label>
            <select name="type" class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                <option value="">Semua</option>
                <option value="in"         {{ request('type')=='in'         ? 'selected':'' }}>Stock In</option>
                <option value="out"        {{ request('type')=='out'        ? 'selected':'' }}>Stock Out</option>
                <option value="adjustment" {{ request('type')=='adjustment' ? 'selected':'' }}>Adjustment</option>
                <option value="return_in"  {{ request('type')=='return_in'  ? 'selected':'' }}>Return In</option>
                <option value="return_out" {{ request('type')=='return_out' ? 'selected':'' }}>Return Out</option>
            </select>
        </div>
        
        <div class="w-40">
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Status</label>
            <select name="status" class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                <option value="">Semua</option>
                <option value="approved" {{ request('status')=='approved' ? 'selected':'' }}>Disetujui</option>
                <option value="pending"  {{ request('status')=='pending'  ? 'selected':'' }}>Pending</option>
                <option value="rejected" {{ request('status')=='rejected' ? 'selected':'' }}>Ditolak</option>
            </select>
        </div>
        
        <div class="w-40">
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" 
                   class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
        </div>
        
        <div class="w-40">
            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" 
                   class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
        </div>
        
        <div class="flex items-center gap-2">
            <button type="submit" class="h-9 px-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm" title="Terapkan Filter">
                <i class="fa-solid fa-filter"></i>
            </button>
            <a href="{{ route('stock.index') }}" 
               class="h-9 px-3.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-sm font-medium transition-colors flex items-center justify-center border border-slate-200 shadow-sm" title="Reset Filter">
                Reset
            </a>
        </div>
        
        <a href="{{ route('stock.create') }}" 
           class="h-9 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold transition-colors flex items-center gap-2 shadow-sm ml-auto">
            <i class="fa-solid fa-plus text-xs"></i> Transaksi Baru
        </a>
    </form>
</div>

{{-- Data Table Panel --}}
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-400 uppercase tracking-wider">
                    <th class="px-4 py-3.5">No. Ref</th>
                    <th class="px-4 py-3.5">Item</th>
                    <th class="px-4 py-3.5 text-center">Tipe</th>
                    <th class="px-4 py-3.5 text-right">Qty</th>
                    <th class="px-4 py-3.5 text-right">Sebelum</th>
                    <th class="px-4 py-3.5 text-right">Sesudah</th>
                    <th class="px-4 py-3.5">Supplier / Customer</th>
                    <th class="px-4 py-3.5 text-center">Status</th>
                    <th class="px-4 py-3.5">Tanggal & Petugas</th>
                    @if(auth()->user()->isAdmin())
                    <th class="px-4 py-3.5 text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($movements as $m)
                <tr class="hover:bg-slate-50/80 transition-colors {{ $m->status === 'pending' ? 'bg-amber-50/30' : '' }}">
                    <!-- No Ref -->
                    <td class="px-4 py-3 font-mono text-xs font-medium text-slate-500 tracking-wider">
                        {{ $m->reference_no }}
                    </td>
                    
                    <!-- Detail Item -->
                    <td class="px-4 py-3 min-w-[180px]">
                        <p class="font-bold text-slate-800 leading-snug">{{ $m->item->name ?? '—' }}</p>
                        <p class="font-mono text-[11px] text-slate-400 font-semibold tracking-wide uppercase mt-0.5">{{ $m->item->sku ?? '' }}</p>
                    </td>
                    
                    <!-- Tipe Badge -->
                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        @php
                        $badges = [
                            'in'         => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'out'        => 'bg-rose-50 text-rose-700 border-rose-200',
                            'adjustment' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'return_in'  => 'bg-blue-50 text-blue-700 border-blue-200',
                            'return_out' => 'bg-slate-100 text-slate-700 border-slate-300'
                        ];
                        $labels = [
                            'in'         => 'Masuk',
                            'out'        => 'Keluar',
                            'adjustment' => 'Penyesuaian',
                            'return_in'  => 'Retur Masuk',
                            'return_out' => 'Retur Keluar'
                        ];
                        @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold border {{ $badges[$m->type] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                            {{ $labels[$m->type] ?? $m->type }}
                        </span>
                    </td>
                    
                    <!-- Jumlah Kuantitas -->
                    <td class="px-4 py-3 text-right font-bold whitespace-nowrap {{ in_array($m->type, ['in', 'return_in']) ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ in_array($m->type, ['in', 'return_in']) ? '+' : '-' }}{{ number_format($m->qty) }}
                    </td>
                    
                    <!-- Log Mutasi Angka -->
                    <td class="px-4 py-3 text-right text-slate-500 whitespace-nowrap">{{ number_format($m->stock_before) }}</td>
                    <td class="px-4 py-3 text-right font-semibold text-slate-700 whitespace-nowrap">{{ number_format($m->stock_after) }}</td>
                    
                    <!-- Kontak / Pihak luar -->
                    <td class="px-4 py-3 text-slate-600 text-xs font-medium max-w-[150px] truncate" title="{{ $m->supplier ?? $m->customer ?? '—' }}">
                        {{ $m->supplier ?? $m->customer ?? '—' }}
                    </td>
                    
                    <!-- Status Transaksi -->
                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        @if($m->status === 'approved')
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">✓ Disetujui</span>
                        @elseif($m->status === 'pending')
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 animate-pulse">● Pending</span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">✗ Ditolak</span>
                        @endif
                    </td>
                    
                    <!-- Tanggal & User -->
                    <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap leading-normal font-medium">
                        {{ $m->transaction_date->format('d/m/Y') }}
                        <span class="block text-[11px] text-slate-400 font-normal mt-0.5">{{ $m->user->name ?? '—' }}</span>
                    </td>
                    
                    <!-- Tombol Persetujuan Khusus Admin -->
                    @if(auth()->user()->isAdmin())
                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        @if($m->status === 'pending')
                        <div class="flex items-center justify-center gap-1.5">
                            <form method="POST" action="{{ route('stock.approve', $m) }}" onsubmit="return confirm('Setujui pergerakan stok ini?')">
                                @csrf
                                <button type="submit" class="px-2 py-1 text-xs bg-emerald-600 hover:bg-emerald-700 text-white rounded font-semibold shadow-sm transition-colors">
                                    Setuju
                                </button>
                            </form>
                            <form method="POST" action="{{ route('stock.reject', $m) }}" onsubmit="return confirm('Tolak pergerakan stok ini?')">
                                @csrf
                                <button type="submit" class="px-2 py-1 text-xs bg-rose-600 hover:bg-rose-700 text-white rounded font-semibold shadow-sm transition-colors">
                                    Tolak
                                </button>
                            </form>
                        </div>
                        @else
                        <span class="text-xs text-slate-300 font-bold">—</span>
                        @endif
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="px-4 py-14 text-center text-slate-400">
                        <div class="max-w-xs mx-auto">
                            <i class="fa-solid fa-arrows-rotate text-4xl text-slate-200 mb-3 block"></i>
                            <p class="text-sm font-semibold text-slate-600 mb-0.5">Tidak Ada Transaksi</p>
                            <p class="text-xs text-slate-400">Data mutasi kosong atau tidak sesuai dengan kata kunci pencarian Anda.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Pagination Bar --}}
    @if($movements->hasPages())
    <div class="px-4 py-3.5 border-t border-slate-100 bg-slate-50/50">
        {{ $movements->links() }}
    </div>
    @endif
</div>
</div>
@endsection