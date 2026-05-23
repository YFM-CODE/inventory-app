@extends('layouts.app')
@section('title', $item->name)
@section('page-title', $item->name)
@section('breadcrumb', 'Inventaris › Item › Detail')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Info Utama --}}
    <div class="lg:col-span-1 space-y-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <!-- Foto Produk / Placeholder -->
            @if($item->photo)
            <img src="{{ Storage::url($item->photo) }}" class="w-full h-44 object-cover rounded-lg mb-4 border border-slate-100">
            @else
            <div class="w-full h-44 bg-slate-50 rounded-lg flex items-center justify-center mb-4 border border-slate-200 border-dashed">
                <div class="text-center">
                    <i class="fa-solid fa-box text-slate-300 text-4xl mb-1.5 block"></i>
                    <span class="text-xs text-slate-400">Tidak ada foto produk</span>
                </div>
            </div>
            @endif

            <!-- Judul & Status Badge -->
            <div class="flex items-start justify-between gap-2 mb-4">
                <div class="min-w-0">
                    <h2 class="font-bold text-slate-800 text-lg leading-snug truncate" title="{{ $item->name }}">{{ $item->name }}</h2>
                    <p class="font-mono text-xs font-semibold text-slate-400 mt-0.5 uppercase tracking-wider">{{ $item->sku }}</p>
                </div>
                <span class="px-2.5 py-1 rounded-md text-xs font-bold whitespace-nowrap {{ $item->isLowStock() ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                    {{ $item->isLowStock() ? 'Stok Rendah' : 'Normal' }}
                </span>
            </div>

            <!-- List Atribut Detail -->
            <div class="space-y-1.5 text-sm">
                <div class="flex justify-between items-center py-2 border-b border-slate-100">
                    <span class="text-slate-400 text-xs font-medium uppercase tracking-wider">Kategori</span>
                    <span class="font-semibold text-slate-700 bg-slate-100 px-2 py-0.5 rounded text-xs border border-slate-200">{{ $item->category->name ?? '—' }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-100">
                    <span class="text-slate-400 text-xs font-medium uppercase tracking-wider">Stok Saat Ini</span>
                    <span class="font-bold text-base {{ $item->isLowStock() ? 'text-rose-600' : 'text-emerald-600' }}">
                        {{ number_format($item->stock_qty) }} <span class="text-xs font-normal text-slate-400">{{ $item->unit }}</span>
                    </span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-100">
                    <span class="text-slate-400 text-xs font-medium uppercase tracking-wider">Minimum Stok</span>
                    <span class="font-medium text-slate-700">{{ number_format($item->min_stock) }} <span class="text-xs text-slate-400">{{ $item->unit }}</span></span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-100">
                    <span class="text-slate-400 text-xs font-medium uppercase tracking-wider">Harga Beli</span>
                    <span class="font-medium text-slate-700">Rp {{ number_format($item->buying_price,0,',','.') }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-100">
                    <span class="text-slate-400 text-xs font-medium uppercase tracking-wider">Harga Jual</span>
                    <span class="font-medium text-slate-700">Rp {{ number_format($item->selling_price,0,',','.') }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-100">
                    <span class="text-slate-400 text-xs font-medium uppercase tracking-wider">Total Nilai Aset</span>
                    <span class="font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-100">Rp {{ number_format($item->assetValue(),0,',','.') }}</span>
                </div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-slate-400 text-xs font-medium uppercase tracking-wider">Lokasi Rak</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                        {{ $item->rack_location ?? '—' }}
                    </span>
                </div>
            </div>

            <!-- Deskripsi Tambahan -->
            @if($item->description)
            <div class="mt-4 pt-3 border-t border-slate-100">
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Deskripsi Tambahan</span>
                <p class="text-xs text-slate-500 leading-relaxed bg-slate-50 p-2.5 rounded-lg border border-slate-100">{{ $item->description }}</p>
            </div>
            @endif
        </div>

        {{-- Tombol Tindakan Cepat --}}
        <div class="flex flex-col gap-2">
            <a href="{{ route('stock.create', ['type'=>'in','item_id'=>$item->id]) }}" 
               class="w-full flex items-center justify-center gap-2 h-10 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-lg transition-colors">
                <i class="fa-solid fa-arrow-down-long text-xs"></i> Stock In (Barang Masuk)
            </a>
            <a href="{{ route('stock.create', ['type'=>'out','item_id'=>$item->id]) }}" 
               class="w-full flex items-center justify-center gap-2 h-10 px-4 bg-rose-600 hover:bg-rose-700 text-white font-semibold text-sm rounded-lg transition-colors">
                <i class="fa-solid fa-arrow-up-long text-xs"></i> Stock Out (Barang Keluar)
            </a>
            @if(auth()->user()->isAdmin())
            <a href="{{ route('items.edit', $item) }}" 
               class="w-full flex items-center justify-center gap-2 h-10 px-4 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm rounded-lg border border-slate-200 shadow-sm transition-all">
                <i class="fa-solid fa-pen text-slate-400 text-xs"></i> Edit Data Item
            </a>
            @endif
        </div>
    </div>

    {{-- Riwayat Transaksi --}}
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col h-fit">
        <div class="px-5 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
            <h3 class="font-bold text-slate-700 text-sm tracking-wide uppercase">Riwayat Pergerakan Stok</h3>
            <i class="fa-solid fa-clock-rotate-left text-slate-400 text-sm"></i>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="px-4 py-3">No. Referensi</th>
                        <th class="px-4 py-3">Tipe</th>
                        <th class="px-4 py-3 text-right">Kuantitas</th>
                        <th class="px-4 py-3 text-right">Awal</th>
                        <th class="px-4 py-3 text-right">Akhir</th>
                        <th class="px-4 py-3">Petugas</th>
                        <th class="px-4 py-3 text-center">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($item->stockMovements as $m)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <!-- Nomor Ref -->
                        <td class="px-4 py-3 font-mono text-xs font-medium text-slate-500 tracking-wider">
                            {{ $m->reference_no }}
                        </td>
                        
                        <!-- Badge Tipe Log -->
                        <td class="px-4 py-3 whitespace-nowrap">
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
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold border {{ $badges[$m->type] ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                {{ $labels[$m->type] ?? $m->type }}
                            </span>
                        </td>
                        
                        <!-- Perubahan Stok -->
                        <td class="px-4 py-3 text-right font-bold whitespace-nowrap {{ in_array($m->type, ['in', 'return_in']) ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ in_array($m->type, ['in', 'return_in']) ? '+' : '-' }}{{ number_format($m->qty) }}
                        </td>
                        
                        <!-- Data Stok Sebelum & Sesudah -->
                        <td class="px-4 py-3 text-right text-slate-500 whitespace-nowrap">{{ number_format($m->stock_before) }}</td>
                        <td class="px-4 py-3 text-right font-semibold text-slate-700 whitespace-nowrap">{{ number_format($m->stock_after) }}</td>
                        
                        <!-- User Operator -->
                        <td class="px-4 py-3 text-slate-600 whitespace-nowrap font-medium">
                            {{ $m->user->name ?? '—' }}
                        </td>
                        
                        <!-- Waktu Transaksi -->
                        <td class="px-4 py-3 text-center text-slate-400 text-xs whitespace-nowrap font-medium">
                            {{ $m->transaction_date->format('d/m/Y') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-slate-400">
                            <div class="max-w-xs mx-auto py-4">
                                <i class="fa-solid fa-clock-rotate-left text-4xl text-slate-200 mb-2.5 block"></i>
                                <p class="text-sm font-semibold text-slate-600 mb-0.5">Belum Ada Pergerakan Stok</p>
                                <p class="text-xs text-slate-400">Semua aktivitas sirkulasi masuk-keluar item akan terekam di sini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection