@extends('layouts.app')
@section('title', 'Tambah Item')
@section('page-title', 'Tambah Item Baru')
@section('breadcrumb', 'Inventaris › Item › Tambah')

@section('content')
<div class="max-w-3xl mx-auto lg:mx-0">
    <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data">
        @csrf
        
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                
                <!-- Nama Item -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Nama Item <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white transition-all" 
                           placeholder="Nama lengkap item">
                </div>

                <!-- SKU -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">SKU <span class="text-red-500">*</span></label>
                    <input type="text" name="sku" value="{{ old('sku', $sku) }}" required 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white transition-all font-mono tracking-wider" 
                           placeholder="SKU-00001">
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Kategori</label>
                    <select name="category_id" class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                        <option value="">— Pilih Kategori —</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Stok Awal -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Stok Awal <span class="text-red-500">*</span></label>
                    <input type="number" name="stock_qty" value="{{ old('stock_qty', 0) }}" min="0" required 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                </div>

                <!-- Minimum Stok -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Minimum Stok <span class="text-red-500">*</span></label>
                    <input type="number" name="min_stock" value="{{ old('min_stock', 5) }}" min="0" required 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                    <p class="text-xs text-slate-400 mt-1">Alert jika stok ≤ nilai ini</p>
                </div>

                <!-- Harga Beli -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Harga Beli (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="buying_price" value="{{ old('buying_price', 0) }}" min="0" step="0.01" required 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                </div>

                <!-- Harga Jual -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="selling_price" value="{{ old('selling_price', 0) }}" min="0" step="0.01" required 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                </div>

                <!-- Satuan -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Satuan <span class="text-red-500">*</span></label>
                    <select name="unit" class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                        @foreach(['pcs','unit','box','lusin','rim','kg','gram','liter','meter','roll'] as $u)
                        <option value="{{ $u }}" {{ old('unit') == $u ? 'selected' : '' }}>{{ $u }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Lokasi Rak -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Lokasi Rak</label>
                    <input type="text" name="rack_location" value="{{ old('rack_location') }}" 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white transition-all" 
                           placeholder="R-A1">
                </div>

                <!-- Deskripsi -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Deskripsi</label>
                    <textarea name="description" rows="3" 
                              class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white transition-all resize-none" 
                              placeholder="Deskripsi item (opsional)">{{ old('description') }}</textarea>
                </div>

                <!-- Foto Produk -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Foto Produk</label>
                    <input type="file" name="photo" accept="image/*" 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer">
                    <p class="text-xs text-slate-400 mt-1">Maks. 2MB (JPG, PNG, WEBP)</p>
                </div>
            </div>

            <!-- Tombol Form -->
            <div class="flex gap-3 pt-4 border-t border-slate-100">
                <button type="submit" class="btn btn-primary px-4 py-2 text-sm">
                    <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan Item
                </button>
                <a href="{{ route('items.index') }}" class="btn btn-secondary px-4 py-2 text-sm">Batal</a>
            </div>
        </div>
    </form>
</div>
@endsection