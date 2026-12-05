<div class="bg-white dark:bg-stone-900 rounded-xl border border-stone-200 dark:border-stone-800 overflow-hidden">
    <div class="px-4 sm:px-5 py-4 border-b border-stone-100 dark:border-stone-800 flex flex-wrap items-center justify-between gap-2">
        <h2 class="text-sm font-semibold text-stone-800 dark:text-stone-200">Penyesuaian Waktu Shalat</h2>
        <span wire:loading class="text-xs text-stone-600 dark:text-stone-400">Menyimpan...</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-stone-100 dark:border-stone-800 bg-stone-50 dark:bg-stone-800/60">
                    <th class="px-5 py-3 text-center text-xs font-semibold text-stone-600 dark:text-stone-300">No</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-stone-600 dark:text-stone-300">Waktu</th>
                    <th class="px-5 py-3 text-center text-xs font-semibold text-stone-600 dark:text-stone-300">Jeda Iqomah (menit)</th>
                    <th class="px-5 py-3 text-center text-xs font-semibold text-stone-600 dark:text-stone-300">Jeda Layar Mati (menit)</th>
                    <th class="px-5 py-3 text-center text-xs font-semibold text-stone-600 dark:text-stone-300">Penyesuaian</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                @foreach($data as $i => $p)
                <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/40 transition">
                    <td class="px-5 py-3.5 text-center text-stone-600 dark:text-stone-400 tabular-nums">{{ $i + 1 }}</td>
                    <td class="px-5 py-3.5 font-medium text-stone-900 dark:text-stone-100">{{ $p['nama'] }}</td>
                    <td class="px-5 py-3.5 text-center">
                        @if($editing === $p['id'] && $editField === 'jeda_iqomah')
                            <input type="number" wire:model="editValue" wire:keydown.enter="saveEdit({{ $p['id'] }}, 'jeda_iqomah')" wire:keydown.escape="cancelEdit" class="w-20 px-2 py-1.5 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm text-center tabular-nums focus:ring-2 focus:ring-blue-600 transition" min="0" wire:focus>
                            <div class="mt-1.5 flex gap-1 justify-center">
                                <button type="button" wire:click="saveEdit({{ $p['id'] }}, 'jeda_iqomah')" wire:loading.attr="disabled" wire:loading.class="opacity-60 cursor-wait" class="px-2.5 py-1 bg-blue-700 text-white text-xs font-medium rounded-lg hover:bg-blue-800 transition">OK</button>
                                <button type="button" wire:click="cancelEdit" wire:loading.attr="disabled" class="px-2.5 py-1 bg-stone-200 dark:bg-stone-700 text-stone-700 dark:text-stone-200 text-xs font-medium rounded-lg hover:bg-stone-300 dark:hover:bg-stone-600 transition">Batal</button>
                            </div>
                        @else
                            <button type="button" wire:click="startEdit({{ $p['id'] }}, 'jeda_iqomah', '{{ $p['jeda_iqomah'] ?? '' }}')" wire:loading.attr="disabled" class="min-h-[36px] px-3 py-1.5 text-xs font-medium rounded-lg cursor-pointer transition tabular-nums bg-blue-50 dark:bg-blue-950/70 hover:bg-blue-100 dark:hover:bg-blue-900/60 text-blue-800 dark:text-blue-300">
                                {{ $p['jeda_iqomah'] ?? '-' }}
                            </button>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-center">
                        @if($editing === $p['id'] && $editField === 'jeda_layar_mati')
                            <input type="number" wire:model="editValue" wire:keydown.enter="saveEdit({{ $p['id'] }}, 'jeda_layar_mati')" wire:keydown.escape="cancelEdit" class="w-20 px-2 py-1.5 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm text-center tabular-nums focus:ring-2 focus:ring-blue-600 transition" min="0" wire:focus>
                            <div class="mt-1.5 flex gap-1 justify-center">
                                <button type="button" wire:click="saveEdit({{ $p['id'] }}, 'jeda_layar_mati')" wire:loading.attr="disabled" wire:loading.class="opacity-60 cursor-wait" class="px-2.5 py-1 bg-blue-700 text-white text-xs font-medium rounded-lg hover:bg-blue-800 transition">OK</button>
                                <button type="button" wire:click="cancelEdit" wire:loading.attr="disabled" class="px-2.5 py-1 bg-stone-200 dark:bg-stone-700 text-stone-700 dark:text-stone-200 text-xs font-medium rounded-lg hover:bg-stone-300 dark:hover:bg-stone-600 transition">Batal</button>
                            </div>
                        @else
                            <button type="button" wire:click="startEdit({{ $p['id'] }}, 'jeda_layar_mati', '{{ $p['jeda_layar_mati'] ?? '' }}')" wire:loading.attr="disabled" class="min-h-[36px] px-3 py-1.5 text-xs font-medium rounded-lg cursor-pointer transition tabular-nums bg-blue-50 dark:bg-blue-950/70 hover:bg-blue-100 dark:hover:bg-blue-900/60 text-blue-800 dark:text-blue-300">
                                {{ $p['jeda_layar_mati'] ?? '-' }}
                            </button>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-center">
                        @if($editing === $p['id'] && $editField === 'penyesuaian')
                            <input type="number" wire:model="editValue" wire:keydown.enter="saveEdit({{ $p['id'] }}, 'penyesuaian')" wire:keydown.escape="cancelEdit" class="w-20 px-2 py-1.5 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm text-center tabular-nums focus:ring-2 focus:ring-blue-600 transition" wire:focus>
                            <div class="mt-1.5 flex gap-1 justify-center">
                                <button type="button" wire:click="saveEdit({{ $p['id'] }}, 'penyesuaian')" wire:loading.attr="disabled" wire:loading.class="opacity-60 cursor-wait" class="px-2.5 py-1 bg-blue-700 text-white text-xs font-medium rounded-lg hover:bg-blue-800 transition">OK</button>
                                <button type="button" wire:click="cancelEdit" wire:loading.attr="disabled" class="px-2.5 py-1 bg-stone-200 dark:bg-stone-700 text-stone-700 dark:text-stone-200 text-xs font-medium rounded-lg hover:bg-stone-300 dark:hover:bg-stone-600 transition">Batal</button>
                            </div>
                        @else
                            <button type="button" wire:click="startEdit({{ $p['id'] }}, 'penyesuaian', '{{ $p['penyesuaian'] ?? '' }}')" wire:loading.attr="disabled" class="min-h-[36px] px-3 py-1.5 text-xs font-medium rounded-lg cursor-pointer transition tabular-nums bg-blue-50 dark:bg-blue-950/70 hover:bg-blue-100 dark:hover:bg-blue-900/60 text-blue-800 dark:text-blue-300">
                                {{ $p['penyesuaian'] ?? '-' }} {{ $p['nama'] === 'Hijriah' ? 'Hari' : 'Menit' }}
                            </button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
