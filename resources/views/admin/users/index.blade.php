@extends('admin.layout')
@section('title', 'Master User')
@section('content')
<div x-data="{ modal: false, editMode: false, item: {} }" @keydown.escape.window="modal = false">
    <div class="bg-white dark:bg-stone-900 rounded-xl border border-stone-200 dark:border-stone-800 overflow-hidden">
        <div class="px-4 sm:px-5 py-4 border-b border-stone-100 dark:border-stone-800 flex flex-wrap justify-between items-center gap-3">
            <h2 class="text-sm font-semibold text-stone-800 dark:text-stone-200">Daftar User</h2>
            <button type="button" @click="editMode = false; item = {}; modal = true" class="min-h-[40px] inline-flex items-center gap-1.5 px-4 py-2 bg-blue-700 text-white text-sm font-medium rounded-lg hover:bg-blue-800 transition">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-100 dark:border-stone-800 bg-stone-50 dark:bg-stone-800/60">
                        <th class="px-5 py-3 text-left text-xs font-semibold text-stone-600 dark:text-stone-300">No</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-stone-600 dark:text-stone-300">UID</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-stone-600 dark:text-stone-300">Nama</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-stone-600 dark:text-stone-300">Role</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-stone-600 dark:text-stone-300">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                    @forelse($users as $i => $u)
                    <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/40 transition">
                        <td class="px-5 py-3.5 text-stone-600 dark:text-stone-400 tabular-nums">{{ $i + 1 }}</td>
                        <td class="px-5 py-3.5 font-medium text-stone-900 dark:text-stone-100">{{ $u->uid }}</td>
                        <td class="px-5 py-3.5 text-stone-700 dark:text-stone-300">{{ $u->nama }}</td>
                        <td class="px-5 py-3.5 text-center">
                            @if($u->is_admin)
                                <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full bg-blue-50 dark:bg-blue-950/70 text-blue-800 dark:text-blue-300">Admin</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium rounded-full bg-stone-100 dark:bg-stone-800 text-stone-700 dark:text-stone-300">User</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <div class="inline-flex items-center gap-2">
                                <button type="button" @click="editMode = true; item = { id: {{ $u->id }}, uid: '{{ addslashes($u->uid) }}', nama: '{{ addslashes($u->nama) }}' }; modal = true" class="min-h-[36px] px-3 py-1.5 bg-amber-700 text-white text-xs font-medium rounded-lg hover:bg-amber-800 transition">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5 inline -mt-0.5"></i> Edit
                                </button>
                                <form method="POST" action="{{ route('users.destroy', $u->id) }}" class="inline" data-confirm="Yakin hapus?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="min-h-[36px] px-3 py-1.5 bg-red-700 text-white text-xs font-medium rounded-lg hover:bg-red-800 transition">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5 inline -mt-0.5"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-5 py-12 text-center">
                        <div class="flex flex-col items-center text-stone-600 dark:text-stone-400">
                            <i data-lucide="inbox" class="w-10 h-10 mb-2"></i>
                            <p class="text-sm font-medium">Belum ada data user</p>
                            <p class="text-xs mt-1">Tambahkan akun pengurus agar bisa mengakses sistem.</p>
                            <button type="button" @click="editMode = false; item = {}; modal = true" class="mt-3 px-3.5 py-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium rounded-lg transition">Tambah User</button>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="modal" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-stone-950/60 p-4" @click.self="modal = false" role="dialog" aria-modal="true">
        <div x-show="modal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
            class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-xl shadow-xl w-full max-w-md max-h-[90vh] overflow-y-auto" @click.stop>
            <div class="flex items-center justify-between px-5 py-4 border-b border-stone-100 dark:border-stone-800">
                <h3 class="text-base font-semibold text-stone-900 dark:text-stone-100" x-text="editMode ? 'Edit User' : 'Tambah User'"></h3>
                <button type="button" @click="modal = false" aria-label="Tutup" class="min-h-[36px] min-w-[36px] flex items-center justify-center text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-800 transition">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form :action="editMode ? '{{ url('/users') }}/' + item.id : '{{ route('users.store') }}'" method="POST">
                @csrf
                <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>
                <div class="px-5 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">User ID</label>
                        <input type="text" name="uid" :value="editMode ? item.uid : ''" required class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Nama</label>
                        <input type="text" name="nama" :value="editMode ? item.nama : ''" required class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Password <span x-show="editMode" class="text-stone-600 dark:text-stone-400 font-normal">(Kosongkan jika tidak diubah)</span></label>
                        <input type="password" name="password" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                        <p class="text-xs text-stone-600 dark:text-stone-400 mt-1">Minimal 8 karakter. User baru tanpa akses admin.</p>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 px-5 py-4 border-t border-stone-100 dark:border-stone-800 bg-stone-50 dark:bg-stone-800/50 rounded-b-xl">
                    <button type="button" @click="modal = false" class="min-h-[40px] px-4 py-2 text-sm font-medium text-stone-700 dark:text-stone-300 bg-white dark:bg-stone-800 border border-stone-300 dark:border-stone-700 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-700 transition">Batal</button>
                    <button type="submit" class="min-h-[40px] px-4 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 transition" x-text="editMode ? 'Simpan' : 'Tambah'"></button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
