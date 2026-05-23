@extends('layouts.app')
@section('title', 'Tambah Pergerakan Stok')
@section('page-title', 'Input Mutasi / Pergerakan Stok')
@section('breadcrumb', 'Pergerakan Stok › Tambah Baru')

@section('content')
<div class="max-w-3xl mx-auto" x-data="{ transactionType: 'in' }">
    
    <!-- Tombol Kembali -->
    <div class="mb-4">
        <a href="{{ route('stock.index') }}" class="btn btn-secondary inline-flex items-center gap-2">
            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Log
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <h2 class="text-lg font-bold text-slate-800">Formulir Mutasi Stok</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pastikan data barang dan kuantitas yang dimasukkan sudah sesuai dengan fisik barang.</p>
        </div>

        <form action="{{ route('stock.store') }}" method="POST" class="p-6 space-y-5">
            @csrf

            <!-- Baris 1: Tipe Transaksi -->
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tipe Pergerakan <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                    <!-- Tipe: MASUK -->
                    <label class="flex flex-col items-center justify-center p-3 border rounded-xl cursor-pointer transition-all text-center group"
                           :class="transactionType === 'in' ? 'border-blue-500 bg-blue-50 text-blue-600 ring-2 ring-blue-500/10' : 'border-slate-200 hover:bg-slate-50 text-slate-600'">
                        <input type="radio" name="type" value="in" class="sr-only" x-model="transactionType">
                        <i class="fa-solid fa-arrow-turn-down text-lg mb-1" :class="transactionType === 'in' ? 'text-blue-600' : 'text-slate-400 group-hover:text-slate-600'"></i>
                        <span class="text-xs font-bold">Barang Masuk</span>
                    </label>

                    <!-- Tipe: KELUAR -->
                    <label class="flex flex-col items-center justify-center p-3 border rounded-xl cursor-pointer transition-all text-center group"
                           :class="transactionType === 'out' ? 'border-rose-500 bg-rose-50 text-rose-600 ring-2 ring-rose-500/10' : 'border-slate-200 hover:bg-slate-50 text-slate-600'">
                        <input type="radio" name="type" value="out" class="sr-only" x-model="transactionType">
                        <i class="fa-solid fa-arrow-turn-up text-lg mb-1" :class="transactionType === 'out' ? 'text-rose-600' : 'text-slate-400 group-hover:text-slate-600'"></i>
                        <span class="text-xs font-bold">Barang Keluar</span>
                    </label>

                    <!-- Tipe: RETUR MASUK -->
                    <label class="flex flex-col items-center justify-center p-3 border rounded-xl cursor-pointer transition-all text-center group"
                           :class="transactionType === 'return_in' ? 'border-emerald-500 bg-emerald-50 text-emerald-600 ring-2 ring-emerald-500/10' : 'border-slate-200 hover:bg-slate-50 text-slate-600'">
                        <input type="radio" name="type" value="return_in" class="sr-only" x-model="transactionType">
                        <i class="fa-solid fa-reply text-lg mb-1" :class="transactionType === 'return_in' ? 'text-emerald-600' : 'text-slate-400 group-hover:text-slate-600'"></i>
                        <span class="text-xs font-bold">Retur Masuk</span>
                    </label>

                    <!-- Tipe: RETUR KELUAR -->
                    <label class="flex flex-col items-center justify-center p-3 border rounded-xl cursor-pointer transition-all text-center group"
                           :class="transactionType === 'return_out' ? 'border-amber-500 bg-amber-50 text-amber-600 ring-2 ring-amber-500/10' : 'border-slate-200 hover:bg-slate-50 text-slate-600'">
                        <input type="radio" name="type" value="return_out" class="sr-only" x-model="transactionType">
                        <i class="fa-solid fa-share text-lg mb-1" :class="transactionType === 'return_out' ? 'text-amber-600' : 'text-slate-400 group-hover:text-slate-600'"></i>
                        <span class="text-xs font-bold">Retur Keluar</span>
                    </label>

                    <!-- Tipe: ADJUSTMENT -->
                    <label class="flex flex-col items-center justify-center p-3 border rounded-xl cursor-pointer transition-all text-center group col-span-2 sm:col-span-1"
                           :class="transactionType === 'adjustment' ? 'border-purple-500 bg-purple-50 text-purple-600 ring-2 ring-purple-500/10' : 'border-slate-200 hover:bg-slate-50 text-slate-600'">
                        <input type="radio" name="type" value="adjustment" class="sr-only" x-model="transactionType">
                        <i class="fa-solid fa-sliders text-lg mb-1" :class="transactionType === 'adjustment' ? 'text-purple-600' : 'text-slate-400 group-hover:text-slate-600'"></i>
                        <span class="text-xs font-bold">Adjustment</span>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Pilih Item -->
                <div>
                    <label for="item_id" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Pilih Item / Barang <span class="text-rose-500">*</span></label>
                    <select name="item_id" id="item_id" required
                            class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700 @error('item_id') border-red-500 @enderror">
                        <option value="" disabled selected>— Pilih Barang —</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                [{{ $item->sku }}] {{ $item->name }} (Stok Saat Ini: {{ $item->stock }})
                            </option>
                        @endforeach
                    </select>
                    @error('item_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Kuantitas (Qty) -->
                <div>
                    <label for="qty" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Jumlah Kuantitas (Qty) <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input type="number" name="qty" id="qty" min="1" value="{{ old('qty') }}" required placeholder="Contoh: 50"
                               class="w-full pl-3 pr-12 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700 font-semibold @error('qty') border-red-500 @enderror">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <span class="text-xs text-slate-400 font-medium">Pcs / Unit</span>
                        </div>
                    </div>
                    @error('qty') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- No. Referensi / No. Dokumen -->
                <div>
                    <label for="reference_no" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">No. Referensi / Surat Jalan</label>
                    <input type="text" name="reference_no" id="reference_no" value="{{ old('reference_no') }}" placeholder="Contoh: PO-2026-001"
                           class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700 font-mono @error('reference_no') border-red-500 @enderror">
                    @error('reference_no') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Tanggal Transaksi -->
                <div>
                    <label for="transaction_date" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Tanggal Aktivitas <span class="text-rose-500">*</span></label>
                    <input type="date" name="transaction_date" id="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" required
                           class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700 @error('transaction_date') border-red-500 @enderror">
                    @error('transaction_date') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Bagian Kondisional Berdasarkan Alpine.js -->
            <div class="grid grid-cols-1 gap-4 animate-fade-in">
                <!-- Input Supplier (Muncul jika tipe: IN atau RETURN_OUT) -->
                <div x-show="transactionType === 'in' || transactionType === 'return_out'" x-cloak>
                    <label for="supplier" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Nama Supplier</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                            <i class="fa-solid fa-truck-field text-xs"></i>
                        </div>
                        <input type="text" name="supplier" id="supplier" value="{{ old('supplier') }}" placeholder="Masukkan nama PT / Supplier penyedia"
                               class="w-full pl-9 pr-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                    </div>
                </div>

                <!-- Input Customer (Muncul jika tipe: OUT atau RETURN_IN) -->
                <div x-show="transactionType === 'out' || transactionType === 'return_in'" x-cloak>
                    <label for="customer" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Nama Customer / Penerima</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                            <i class="fa-solid fa-user-tag text-xs"></i>
                        </div>
                        <input type="text" name="customer" id="customer" value="{{ old('customer') }}" placeholder="Masukkan nama pembeli atau departemen tujuan"
                               class="w-full pl-9 pr-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                    </div>
                </div>

                <!-- Informasi khusus untuk tipe ADJUSTMENT -->
                <div x-show="transactionType === 'adjustment'" x-cloak 
                     class="p-3 bg-purple-50 border border-purple-100 rounded-lg text-xs text-purple-800 flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-info text-base mt-0.5 text-purple-500 flex-shrink-0"></i>
                    <div>
                        <span class="font-bold block mb-0.5">Catatan Perubahan Fisik (Stock Opname)</span>
                        Gunakan tipe adjustment jika jumlah stok riil di gudang berbeda dengan aplikasi akibat barang rusak, hilang, atau selisih hitung audit berkala.
                    </div>
                </div>
            </div>

            <!-- Keterangan / Notes tambahan -->
            <div>
                <label for="notes" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Keterangan Tambahan / Alasan</label>
                <textarea name="notes" id="notes" rows="3" placeholder="Tambahkan rincian/alasan mutasi di sini jika diperlukan..."
                          class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700 resize-none"></textarea>
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <a href="{{ route('stock.index') }}" class="btn btn-secondary">
                    Batalkan
                </a>
                <button type="submit" class="btn btn-primary px-5 shadow-md shadow-blue-500/10">
                    <i class="fa-solid fa-floppy-disk text-xs"></i> Simpan Transaksi
                </button>
            </div>

            
        </form>
    </div>
</div>
@endsection