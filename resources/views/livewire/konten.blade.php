<div x-data="{ modal: false, editMode: false, item: {} }">
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-sm font-semibold text-gray-700">Daftar Konten</h3>
            <button @click="editMode = false; item = {}; modal = true" class="inline-flex items-center gap-1.5 px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/50">
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Posisi</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Teks</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($data as $i => $k)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-5 py-3.5 text-gray-500">{{ $i + 1 }}</td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="inline-flex px-2 py-0.5 text-xs font-medium rounded-full {{ $k['posisi'] == '1' ? 'bg-blue-50 text-blue-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $k['posisi'] == '1' ? 'Tengah' : 'Bawah' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-gray-700 max-w-xs truncate">{{ Str::limit($k['teks'], 60) }}</td>
                        <td class="px-5 py-3.5 text-center">
                            <button wire:click="toggleStatus({{ $k['id'] }})" class="px-3 py-1 text-xs font-medium rounded-lg cursor-pointer transition {{ $k['status'] == '1' ? 'bg-green-50 text-green-700 hover:bg-green-100' : 'bg-red-50 text-red-700 hover:bg-red-100' }}">
                                {{ $k['status'] == '1' ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <div class="inline-flex items-center gap-2">
                                <button @click="editMode = true; item = { id: {{ $k['id'] }}, posisi: '{{ $k['posisi'] }}', arab: @js($k['arab'] ?? ''), teks: @js($k['teks']), masa_tayang: '{{ $k['masa_tayang'] ?? '0' }}', tgl_mulai: '{{ $k['tgl_mulai'] ?? '' }}', tgl_selesai: '{{ $k['tgl_selesai'] ?? '' }}', durasi: {{ $k['durasi'] ?? 10 }}, status: '{{ $k['status'] }}' }; modal = true" class="px-3 py-1.5 bg-amber-50 text-amber-700 text-xs font-medium rounded-lg hover:bg-amber-100 transition">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5 inline -mt-0.5"></i> Edit
                                </button>
                                <form method="POST" action="{{ route('konten.destroy', $k['id']) }}" class="inline" data-confirm="Yakin hapus?">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1.5 bg-red-50 text-red-700 text-xs font-medium rounded-lg hover:bg-red-100 transition">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5 inline -mt-0.5"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-5 py-12 text-center">
                        <div class="flex flex-col items-center text-gray-400">
                            <i data-lucide="inbox" class="w-10 h-10 mb-2"></i>
                            <p class="text-sm">Belum ada konten</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="modal" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" @click.self="modal = false">
        <div x-show="modal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
            class="bg-white rounded-xl shadow-xl w-full max-w-lg" @click.stop>
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <h3 class="text-base font-semibold text-gray-900" x-text="editMode ? 'Edit Konten' : 'Tambah Konten'"></h3>
                <button @click="modal = false" class="p-1 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form :action="editMode ? '{{ url('/konten') }}/' + item.id : '{{ route('konten.store') }}'" method="POST">
                @csrf
                <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>
                <div class="px-5 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Posisi</label>
                        <select name="posisi" x-effect="$el.value = (editMode && item.posisi) ? item.posisi : '1'" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                            <option value="1">Tengah</option>
                            <option value="2">Bawah</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Teks Arab <span class="text-gray-400 font-normal">(opsional)</span></label>
                        <textarea name="arab" rows="2" x-text="editMode ? item.arab : ''" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm text-right text-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition" dir="rtl"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Teks</label>
                        <textarea name="teks" rows="3" required x-text="editMode ? item.teks : ''" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Masa Tayang</label>
                        <select name="masa_tayang" x-effect="$el.value = (editMode && item.masa_tayang) ? item.masa_tayang : '0'" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                            <option value="0">Setiap Hari</option>
                            <option value="1">Senin - Kamis</option>
                            <option value="2">Jumat - Minggu</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Tgl Mulai</label>
                            <input type="date" name="tgl_mulai" :value="editMode ? item.tgl_mulai : ''" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Tgl Selesai</label>
                            <input type="date" name="tgl_selesai" :value="editMode ? item.tgl_selesai : ''" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Durasi (detik)</label>
                            <input type="number" name="durasi" :value="editMode ? item.durasi : 10" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                            <select name="status" x-effect="$el.value = (editMode && item.status) ? item.status : '1'" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 px-5 py-4 border-t border-gray-100 bg-gray-50/50 rounded-b-xl">
                    <button type="button" @click="modal = false" class="px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition" x-text="editMode ? 'Simpan' : 'Tambah'"></button>
                </div>
            </form>
        </div>
    </div>
</div>
