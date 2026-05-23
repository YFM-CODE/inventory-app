@extends('layouts.app')
@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')
@section('breadcrumb', 'Admin › Daftar Pengguna')

@section('content')
<div class="space-y-6" x-data="{ userModalOpen: false, isEdit: false, formAction: '', userData: { name: '', email: '', role: '' } }">
    
    <!-- Blok Ringkasan / Metrik Menggunakan Data Pagination -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100 flex-shrink-0">
                <i class="fa-solid fa-users text-sm"></i>
            </div>
            <div>
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Pengguna</span>
                <span class="text-xl font-bold text-slate-800">{{ $users->total() }}</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-10 h-10 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center border border-purple-100 flex-shrink-0">
                <i class="fa-solid fa-user-shield text-sm"></i>
            </div>
            <div>
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Administrator</span>
                <span class="text-xl font-bold text-slate-800">{{ \App\Models\User::where('role', 'admin')->count() }}</span>
            </div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100 flex-shrink-0">
                <i class="fa-solid fa-user-gear text-sm"></i>
            </div>
            <div>
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Staff / Operator</span>
                <span class="text-xl font-bold text-slate-800">{{ \App\Models\User::where('role', 'staff')->count() }}</span>
            </div>
        </div>
    </div>

    <!-- Alert Flash Message jika validasi gagal/sukses dari backend -->
    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-sm flex gap-3">
            <i class="fa-solid fa-triangle-exclamation text-base mt-0.5 flex-shrink-0"></i>
            <div>
                <span class="font-bold block mb-1">Gagal menyimpan data:</span>
                <ul class="list-disc pl-4 space-y-0.5 text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Toolbar Utama -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="text-sm text-slate-500">
            Daftar hak akses pengguna aplikasi <span class="font-semibold text-slate-700">StokPro</span>.
        </div>
        <div>
            <button type="button" 
                    @click="isEdit = false; formAction = '{{ route('users.store') }}'; userData = { name: '', email: '', role: 'staff' }; userModalOpen = true"
                    class="btn btn-primary shadow-sm shadow-blue-500/10 w-full sm:w-auto">
                <i class="fa-solid fa-user-plus text-xs"></i> Tambah User Baru
            </button>
        </div>
    </div>

    <!-- Tabel Data User -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="px-6 py-3.5 w-12 text-center">Inisial</th>
                        <th class="px-6 py-3.5">Nama Lengkap</th>
                        <th class="px-6 py-3.5">Alamat Email</th>
                        <th class="px-6 py-3.5 text-center">Hak Akses / Role</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-3.5 text-center">
                                <div class="w-9 h-9 mx-auto bg-gradient-to-br from-slate-700 to-slate-800 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            </td>
                            <td class="px-6 py-3.5 font-semibold text-slate-800">
                                {{ $user->name }}
                                @if(auth()->id() === $user->id)
                                    <span class="ml-1.5 bg-blue-100 text-blue-700 text-[10px] font-bold px-1.5 py-0.5 rounded-full">Anda</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-slate-600 font-mono text-xs">
                                {{ $user->email }}
                            </td>
                            <td class="px-6 py-3.5 text-center whitespace-nowrap">
                                @if($user->role === 'admin')
                                    <span class="badge badge-danger uppercase tracking-wider text-[10px]">Admin</span>
                                @else
                                    <span class="badge badge-info uppercase tracking-wider text-[10px]">Staff</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex gap-1.5">
                                    <button type="button" 
                                            @click="isEdit = true; formAction = '{{ route('users.update', $user->id) }}'; userData = { name: '{{ $user->name }}', email: '{{ $user->email }}', role: '{{ $user->role }}' }; userModalOpen = true"
                                            class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-all" 
                                            title="Ubah Data">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>

                                    @if(auth()->id() !== $user->id)
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-md transition-all" title="Hapus User">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @else
                                        <div class="w-8"></div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                <i class="fa-solid fa-users-slash text-3xl text-slate-200 mb-2 block"></i>
                                Tidak ditemukan data pengguna lain.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Links di Bawah Tabel -->
        @if($users->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- MODAL POPUP: FORM TAMBAH / EDIT USER -->
    <div x-show="userModalOpen" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/60"
         x-transition.opacity x-cloak>
        
        <div class="bg-white rounded-xl max-w-md w-full border border-slate-200 shadow-xl overflow-hidden"
             @click.away="userModalOpen = false">
            
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                <h3 class="font-bold text-slate-800" x-text="isEdit ? 'Ubah Data Pengguna' : 'Tambah Pengguna Baru'"></h3>
                <button type="button" class="text-slate-400 hover:text-slate-600" @click="userModalOpen = false">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form :action="formAction" method="POST" class="p-6 space-y-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" required x-model="userData.name" placeholder="Contoh: Ahmad Subarjo"
                           class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Email Kerja</label>
                    <input type="email" name="email" required x-model="userData.email" placeholder="contoh@stokpro.com"
                           class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Peran / Role</label>
                    <select name="role" required x-model="userData.role"
                            class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                        <option value="staff">Staff (Hanya Input & Lihat Log)</option>
                        <option value="admin">Admin (Akses Penuh Manajemen)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                        Password 
                        <span x-show="isEdit" class="text-[10px] text-slate-400 font-normal capitalize">(Kosongkan jika tidak diganti)</span>
                    </label>
                    <input type="password" name="password" :required="!isEdit" placeholder="••••••••"
                           class="w-full px-3 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" class="btn btn-secondary" @click="userModalOpen = false">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-floppy-disk text-xs"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection