<div class="bg-white dark:bg-stone-900 rounded-xl border border-stone-200 dark:border-stone-800 overflow-hidden">
    <div class="px-4 sm:px-5 py-4 border-b border-stone-100 dark:border-stone-800 flex flex-wrap justify-between items-center gap-2">
        <h2 class="text-sm font-semibold text-stone-800 dark:text-stone-200">Jadwal Imam <span class="text-stone-600 dark:text-stone-400 font-normal">(Klik sel untuk edit)</span></h2>
        <div class="flex gap-2 items-center">
            <span wire:loading class="text-xs text-stone-600 dark:text-stone-400">Menyimpan...</span>
            @if($savedMessage)
                <span class="inline-flex items-center gap-1.5 text-sm text-emerald-800 dark:text-emerald-300 font-medium" x-data x-text="$store.flash" x-init="$wire.on('flash-message', msg => { $store.flash = msg; setTimeout(() => $store.flash = '', 3000); })">
                </span>
            @endif
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                @php
                    $waktuLabels = [
                        'subuh' => 'Subuh',
                        'dzuhur' => 'Zuhur',
                        'ashar' => 'Asar',
                        'maghrib' => 'Magrib',
                        'isya' => 'Isya',
                    ];
                @endphp
                <tr class="border-b border-stone-100 dark:border-stone-800 bg-stone-50 dark:bg-stone-800/60">
                    <th class="px-5 py-3 text-left text-xs font-semibold text-stone-600 dark:text-stone-300">Hari</th>
                    @foreach($waktus as $w)
                    <th class="px-5 py-3 text-center text-xs font-semibold text-stone-600 dark:text-stone-300">{{ $waktuLabels[$w] ?? ucfirst($w) }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                @foreach($data as $hari => $row)
                <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/40 transition">
                    <td class="px-5 py-3 font-medium text-stone-900 dark:text-stone-100 capitalize">{{ $hari }}</td>
                    @foreach($waktus as $w)
                    <td class="px-5 py-3 text-center">
                        @if($editing === $hari && $editField === $w)
                            <select wire:model="editValue" wire:keydown.enter="saveEdit('{{ $hari }}', '{{ $w }}')" wire:keydown.escape="cancelEdit" class="w-full px-2 py-1.5 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm text-center focus:ring-2 focus:ring-blue-600 transition" wire:focus>
                                <option value="">-</option>
                                @foreach($petugasList as $p)
                                <option value="{{ $p['id'] }}">{{ $p['nama'] }}</option>
                                @endforeach
                            </select>
                            <div class="mt-1.5 flex gap-1 justify-center">
                                <button type="button" wire:click="saveEdit('{{ $hari }}', '{{ $w }}')" wire:loading.attr="disabled" wire:loading.class="opacity-60 cursor-wait" class="px-2.5 py-1 bg-blue-700 text-white text-xs font-medium rounded-lg hover:bg-blue-800 transition">Simpan</button>
                                <button type="button" wire:click="cancelEdit" wire:loading.attr="disabled" class="px-2.5 py-1 bg-stone-200 dark:bg-stone-700 text-stone-700 dark:text-stone-200 text-xs font-medium rounded-lg hover:bg-stone-300 dark:hover:bg-stone-600 transition">Batal</button>
                            </div>
                        @else
                            <button type="button" wire:click="startEdit('{{ $hari }}', '{{ $w }}', '{{ $row[$w] ?? '' }}')" wire:loading.attr="disabled" class="w-full min-h-[36px] px-2.5 py-1.5 text-xs font-medium rounded-lg cursor-pointer transition bg-blue-50 dark:bg-blue-950/70 hover:bg-blue-100 dark:hover:bg-blue-900/60 text-blue-800 dark:text-blue-300">
                                @php
                                    $petugasId = $row[$w] ?? null;
                                    $petugasName = '-';
                                    if ($petugasId) {
                                        foreach ($petugasList as $p) {
                                            if ((string)$p['id'] === (string)$petugasId) {
                                                $petugasName = $p['nama'];
                                                break;
                                            }
                                        }
                                    }
                                @endphp
                                {{ $petugasName }}
                            </button>
                        @endif
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
