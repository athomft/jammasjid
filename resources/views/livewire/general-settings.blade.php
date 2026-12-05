<div class="bg-white dark:bg-stone-900 rounded-xl border border-stone-200 dark:border-stone-800 overflow-hidden">
    <div class="px-4 sm:px-5 py-4 border-b border-stone-100 dark:border-stone-800 flex items-center justify-between gap-2">
        <h2 class="text-sm font-semibold text-stone-800 dark:text-stone-200">Pengaturan Umum</h2>
        <span wire:loading class="text-xs text-stone-600 dark:text-stone-400">Menyimpan...</span>
    </div>
    <div class="divide-y divide-stone-100 dark:divide-stone-800">
        @foreach($data as $s)
        <div class="px-4 sm:px-5 py-4 flex items-center justify-between gap-4 hover:bg-stone-50 dark:hover:bg-stone-800/40 transition">
            <div>
                <p class="text-sm font-medium text-stone-900 dark:text-stone-100">{{ $s['nama'] }}</p>
                <p class="text-xs text-stone-600 dark:text-stone-400 mt-0.5">{{ $s['keterangan'] }}</p>
            </div>
            <div class="shrink-0">
                <button type="button" wire:click="toggleStatus({{ $s['id'] }})" wire:loading.attr="disabled" wire:loading.class="opacity-60 cursor-wait" class="min-h-[40px] min-w-[64px] px-4 py-2 text-sm font-medium rounded-lg cursor-pointer transition {{ $s['status'] == '1' ? 'bg-emerald-50 dark:bg-emerald-950/70 text-emerald-800 dark:text-emerald-300 hover:bg-emerald-100 dark:hover:bg-emerald-900/60' : 'bg-stone-100 dark:bg-stone-800 text-stone-700 dark:text-stone-300 hover:bg-stone-200 dark:hover:bg-stone-700' }}">
                    {{ $s['status'] == '1' ? 'On' : 'Off' }}
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>
