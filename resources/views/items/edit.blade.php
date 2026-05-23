@extends('layouts.app')
@section('title', 'Edit Item')
@section('page-title', 'Edit Item')
@section('breadcrumb', 'Inventaris › Item › Edit')

@section('content')
<div class="max-w-3xl mx-auto lg:mx-0">
    <form method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                
                <!-- Nama Item -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Nama Item <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $item->name) }}" required 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                </div>

                <!-- SKU -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">SKU <span class="text-red-500">*</span></label>
                    <input type="text" name="sku" value="{{ old('sku', $item->sku) }}" required 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all font-mono tracking-wider">
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Kategori</label>
                    <select name="category_id" class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                        <option value="">— Pilih Kategori —</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $item->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Stok Saat Ini (Disabled) -->
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">Stok Saat Ini</label>
                    <input type="number" value="{{ $item->stock_qty }}" disabled 
                           class="w-full text-sm bg-slate-100 border border-slate-200 rounded-lg px-3 py-2 text-slate-400 cursor-not-allowed">
                    <p class="text-xs text-amber-600 font-medium mt-1">
                        <i class="fa-solid fa-circle-info text-[10px]"></i> Ubah stok via Pergerakan Stok
                    </p>
                </div>

                <!-- Minimum Stok -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Minimum Stok <span class="text-red-500">*</span></label>
                    <input type="number" name="min_stock" value="{{ old('min_stock', $item->min_stock) }}" min="0" required 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                </div>

                <!-- Harga Beli -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Harga Beli (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="buying_price" value="{{ old('buying_price', $item->buying_price) }}" min="0" step="0.01" required 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                </div>

                <!-- Harga Jual -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Harga Jual (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="selling_price" value="{{ old('selling_price', $item->selling_price) }}" min="0" step="0.01" required 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                </div>

                <!-- Satuan -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Satuan <span class="text-red-500">*</span></label>
                    <select name="unit" class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                        @foreach(['pcs','unit','box','lusin','rim','kg','gram','liter','meter','roll'] as $u)
                        <option value="{{ $u }}" {{ old('unit', $item->unit) == $u ? 'selected' : '' }}>{{ $u }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Lokasi Rak -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Lokasi Rak</label>
                    <input type="text" name="rack_location" value="{{ old('rack_location', $item->rack_location) }}" 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all">
                </div>

                <!-- Deskripsi -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Deskripsi</label>
                    <textarea name="description" rows="3" 
                              class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:outline-none focus:border-blue-500 focus:bg-white transition-all resize-none">{{ old('description', $item->description) }}</textarea>
                </div>

                <!-- Foto Produk -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Foto Produk</label>
                    @if($item->photo)
                    <div class="mb-3 flex items-center gap-3 p-2 bg-slate-50 border border-slate-200 rounded-lg w-fit">
                        <img src="{{ Storage::url($item->photo) }}" class="h-14 w-14 rounded-md object-cover border border-slate-200">
                        <div>
                            <p class="text-xs font-medium text-slate-600">Foto saat ini aktif</p>
                            <p class="text-[11px] text-slate-400">Upload foto baru untuk mengganti</p>
                        </div>
                    </div>
                    @endif
                    <input type="file" name="photo" accept="image/*" 
                           class="w-full text-sm bg-slate-50 border border-slate-200 rounded-lg text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer">
                </div>
            </div>

            <!-- Tombol Form -->
            <div class="flex gap-3 pt-4 border-t border-slate-100">
                <button type="submit" class="btn btn-primary px-4 py-2 text-sm">
                    <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan Perubahan
                </button>
                <a href="{{ route('items.index') }}" class="btn btn-secondary px-4 py-2 text-sm">Batal</a>
            </div>
        </div>
    </form>
</div>
@endsection