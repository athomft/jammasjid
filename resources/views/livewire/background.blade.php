<div x-data="{ modal: false }" @keydown.escape.window="modal = false">
    <div class="bg-white dark:bg-stone-900 rounded-xl border border-stone-200 dark:border-stone-800 overflow-hidden">
        <div class="px-4 sm:px-5 py-4 border-b border-stone-100 dark:border-stone-800 flex flex-wrap justify-between items-center gap-3">
            <div class="flex gap-2">
                <a href="{{ route('pengaturan.background', 'picture') }}" class="min-h-[40px] inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition {{ $tipe === 'picture' ? 'bg-blue-700 text-white' : 'bg-stone-100 dark:bg-stone-800 text-stone-700 dark:text-stone-300 hover:bg-stone-200 dark:hover:bg-stone-700' }}">Pictures</a>
                <a href="{{ route('pengaturan.background', 'video') }}" class="min-h-[40px] inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition {{ $tipe === 'video' ? 'bg-blue-700 text-white' : 'bg-stone-100 dark:bg-stone-800 text-stone-700 dark:text-stone-300 hover:bg-stone-200 dark:hover:bg-stone-700' }}">Videos</a>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if(count($data) > 0)
                <button type="button" wire:click="activateAll" wire:loading.attr="disabled" wire:loading.class="opacity-60 cursor-wait" class="min-h-[36px] inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-700 text-white text-xs font-medium rounded-lg hover:bg-emerald-800 transition">
                    <i data-lucide="power" class="w-3.5 h-3.5"></i> Aktifkan Semua
                </button>
                <button type="button" wire:click="deactivateAll" wire:loading.attr="disabled" wire:loading.class="opacity-60 cursor-wait" class="min-h-[36px] inline-flex items-center gap-1 px-3 py-1.5 bg-stone-700 text-white text-xs font-medium rounded-lg hover:bg-stone-800 transition">
                    <i data-lucide="power-off" class="w-3.5 h-3.5"></i> Nonaktifkan Semua
                </button>
                @endif
                <button type="button" @click="modal = true" class="min-h-[40px] inline-flex items-center gap-1.5 px-4 py-2 bg-blue-700 text-white text-sm font-medium rounded-lg hover:bg-blue-800 transition">
                    <i data-lucide="plus" class="w-4 h-4"></i> Tambah
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-100 dark:border-stone-800 bg-stone-50 dark:bg-stone-800/60">
                        <th class="px-5 py-3 text-center text-xs font-semibold text-stone-600 dark:text-stone-300">No</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-stone-600 dark:text-stone-300">Tanggal</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-stone-600 dark:text-stone-300">File</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-stone-600 dark:text-stone-300">Status</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-stone-600 dark:text-stone-300">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                    @forelse($data as $i => $b)
                    <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/40 transition">
                        <td class="px-5 py-3.5 text-center text-stone-600 dark:text-stone-400 tabular-nums">{{ $i + 1 }}</td>
                        <td class="px-5 py-3.5 text-center text-stone-600 dark:text-stone-400 tabular-nums">{{ \Carbon\Carbon::parse($b['created_at'])->translatedFormat('d M Y H:i') ?? '-' }}</td>
                        <td class="px-5 py-3.5">
                            @if($b['tipe'] === 'picture')
                                <img src="{{ asset('uploads/images/' . $b['file']) }}" alt="Background {{ $i + 1 }}" class="h-16 rounded-lg object-cover">
                            @else
                                <video src="{{ asset('uploads/videos/' . $b['file']) }}" class="h-16 rounded-lg" muted></video>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <button type="button" wire:click="toggleStatus({{ $b['id'] }})" wire:loading.attr="disabled" wire:loading.class="opacity-60 cursor-wait" title="Klik untuk {{ $b['status'] == '1' ? 'nonaktifkan' : 'aktifkan' }}" class="min-h-[36px] inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-full cursor-pointer transition {{ $b['status'] == '1' ? 'bg-emerald-50 dark:bg-emerald-950/70 text-emerald-800 dark:text-emerald-300 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 border border-emerald-200 dark:border-emerald-800' : 'bg-stone-100 dark:bg-stone-800 text-stone-700 dark:text-stone-300 hover:bg-stone-200 dark:hover:bg-stone-700 border border-stone-200 dark:border-stone-700' }}">
                                <span class="w-2 h-2 rounded-full {{ $b['status'] == '1' ? 'bg-emerald-600' : 'bg-stone-400' }}"></span>
                                {{ $b['status'] == '1' ? 'Aktif' : 'Nonaktif' }}
                            </button>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <form method="POST" action="{{ route('pengaturan.background.destroy', $b['id']) }}" class="inline" data-confirm="Yakin hapus?">
                                @csrf @method('DELETE')
                                <button type="submit" class="min-h-[36px] px-3 py-1.5 bg-red-700 text-white text-xs font-medium rounded-lg hover:bg-red-800 transition">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5 inline -mt-0.5"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-5 py-12 text-center">
                        <div class="flex flex-col items-center text-stone-600 dark:text-stone-400">
                            <i data-lucide="inbox" class="w-10 h-10 mb-2"></i>
                            <p class="text-sm font-medium">Belum ada background {{ $tipe === 'picture' ? 'gambar' : 'video' }}</p>
                            <p class="text-xs mt-1">Unggah media agar tampil sebagai latar pada layar utama.</p>
                            <button type="button" @click="modal = true" class="mt-3 px-3.5 py-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium rounded-lg transition">Upload Background</button>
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
            class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto" @click.stop>
            <div class="flex items-center justify-between px-5 py-4 border-b border-stone-100 dark:border-stone-800">
                <h3 class="text-base font-semibold text-stone-900 dark:text-stone-100">Upload Background</h3>
                <button type="button" @click="modal = false" aria-label="Tutup" class="min-h-[36px] min-w-[36px] flex items-center justify-center text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-800 transition">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form action="{{ route('pengaturan.background.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="px-5 py-4">
                    <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">File (Gambar / Video)</label>
                    <input type="file" name="file" required accept="image/*,video/*" class="w-full text-sm text-stone-600 dark:text-stone-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 dark:file:bg-blue-950/70 file:text-blue-800 dark:file:text-blue-300 hover:file:bg-blue-100 dark:hover:file:bg-blue-900/60 file:cursor-pointer file:transition">
                </div>
                <div class="flex items-center justify-end gap-2 px-5 py-4 border-t border-stone-100 dark:border-stone-800 bg-stone-50 dark:bg-stone-800/50 rounded-b-xl">
                    <button type="button" @click="modal = false" class="min-h-[40px] px-4 py-2 text-sm font-medium text-stone-700 dark:text-stone-300 bg-white dark:bg-stone-800 border border-stone-300 dark:border-stone-700 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-700 transition">Batal</button>
                    <button type="submit" class="min-h-[40px] px-4 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 transition">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>
