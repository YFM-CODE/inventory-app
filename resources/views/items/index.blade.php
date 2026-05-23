@extends('layouts.app')
@section('title', 'Manajemen Item')
@section('page-title', 'Manajemen Item')
@section('breadcrumb', 'Daftar semua item inventaris')

@section('content')
<div class="space-y-4">
    {{-- Filter bar --}}
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <!-- Cari Item -->
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Cari Item</label>
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama atau SKU..."
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg pl-9 pr-3 py-2 text-slate-700 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                </div>
            </div>
            
            <!-- Kategori -->
            <div class="w-full sm:w-48">
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Kategori</label>
                <select name="category" class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                    <option value="">Semua</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Status Stok -->
            <div class="w-full sm:w-40">
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Status Stok</label>
                <select name="stock" class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                    <option value="">Semua</option>
                    <option value="low"   {{ request('stock')=='low'   ? 'selected':'' }}>Menipis</option>
                    <option value="empty" {{ request('stock')=='empty' ? 'selected':'' }}>Habis</option>
                </select>
            </div>
            
            <!-- Tombol Aksi Filter -->
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <button type="submit" class="btn btn-primary h-[38px] px-4 flex-1 sm:flex-initial">
                    <i class="fa-solid fa-filter text-xs"></i> Filter
                </button>
                <a href="{{ route('items.index') }}" class="btn btn-secondary h-[38px] px-4 flex-1 sm:flex-initial">
                    Reset
                </a>
            </div>
            
            <!-- Tambah Item (Admin Only) -->
            @if(auth()->user()->isAdmin())
            <a href="{{ route('items.create') }}" class="btn h-[38px] px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-lg transition-colors ml-auto w-full sm:w-auto">
                <i class="fa-solid fa-plus"></i> Tambah Item
            </a>
            @endif
        </form>
    </div>

    {{-- Table Container --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-3.5">Item</th>
                        <th class="px-4 py-3.5">SKU</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5 text-right">Stok</th>
                        <th class="px-4 py-3.5 text-right">Harga Beli</th>
                        <th class="px-4 py-3.5 text-right">Harga Jual</th>
                        <th class="px-4 py-3.5 text-center">Rak</th>
                        <th class="px-6 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <!-- Info Item -->
                        <td class="px-6 py-3.5">
                            <div class="flex items-center gap-3">
                                @if($item->photo)
                                <img src="{{ Storage::url($item->photo) }}" class="w-9 h-9 rounded-lg object-cover border border-slate-100 flex-shrink-0">
                                @else
                                <div class="w-9 h-9 bg-slate-100 rounded-lg flex items-center justify-center border border-slate-100 flex-shrink-0">
                                    <i class="fa-solid fa-box text-slate-400 text-xs"></i>
                                </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-800 truncate">{{ $item->name }}</p>
                                    <p class="text-xs text-slate-400 mt-0.5 truncate">{{ $item->unit }}</p>
                                </div>
                            </div>
                        </td>
                        
                        <!-- SKU -->
                        <td class="px-4 py-3.5 font-mono text-xs font-medium text-slate-500 tracking-wider">
                            {{ $item->sku }}
                        </td>
                        
                        <!-- Kategori -->
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <span class="badge badge-info">{{ $item->category->name ?? '—' }}</span>
                        </td>
                        
                        <!-- Stok -->
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            <span class="font-bold {{ $item->isLowStock() ? 'text-red-600' : 'text-slate-800' }}">
                                {{ number_format($item->stock_qty) }}
                            </span>
                            @if($item->isLowStock())
                                <i class="fa-solid fa-triangle-exclamation text-red-400 text-xs ml-1" title="Stok menipis!"></i>
                            @endif
                        </td>
                        
                        <!-- Harga Beli & Jual -->
                        <td class="px-4 py-3.5 text-right font-medium text-slate-600 whitespace-nowrap">
                            Rp {{ number_format($item->buying_price,0,',','.') }}
                        </td>
                        <td class="px-4 py-3.5 text-right font-medium text-slate-600 whitespace-nowrap">
                            Rp {{ number_format($item->selling_price,0,',','.') }}
                        </td>
                        
                        <!-- Lokasi Rak -->
                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                            <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                {{ $item->rack_location ?? '—' }}
                            </span>
                        </td>
                        
                        <!-- Tombol Aksi -->
                        <td class="px-6 py-3.5 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('items.show', $item) }}" class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Detail">
                                    <i class="fa-solid fa-eye text-sm"></i>
                                </a>
                                @if(auth()->user()->isAdmin())
                                <a href="{{ route('items.edit', $item) }}" class="p-1.5 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition-colors" title="Edit">
                                    <i class="fa-solid fa-pen text-sm"></i>
                                </a>
                                <form method="POST" action="{{ route('items.destroy', $item) }}"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus item {{ $item->name }}?')\" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                        <i class="fa-solid fa-trash text-sm"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-16 text-center text-slate-400">
                            <div class="max-w-xs mx-auto">
                                <i class="fa-solid fa-box-open text-5xl text-slate-300 mb-3 block"></i>
                                <p class="text-base font-semibold text-slate-700 mb-1">Data Tidak Ditemukan</p>
                                <p class="text-xs text-slate-400">Silakan ubah kata kunci pencarian atau bersihkan filter Anda.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination Area --}}
        @if($items->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $items->links() }}
        </div>
        @endif
    </div>
</div>
@endsection