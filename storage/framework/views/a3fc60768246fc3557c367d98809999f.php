<div x-data="{ modal: false, editMode: false, item: {} }" @keydown.escape.window="modal = false">
    <div class="bg-white dark:bg-stone-900 rounded-xl border border-stone-200 dark:border-stone-800 overflow-hidden">
        <div class="px-4 sm:px-5 py-4 border-b border-stone-100 dark:border-stone-800 flex flex-wrap justify-between items-center gap-3">
            <h2 class="text-sm font-semibold text-stone-800 dark:text-stone-200">Daftar Konten Tengah</h2>
            <button type="button" @click="editMode = false; item = {}; modal = true" class="min-h-[40px] inline-flex items-center gap-1.5 px-4 py-2 bg-blue-700 text-white text-sm font-medium rounded-lg hover:bg-blue-800 transition">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-100 dark:border-stone-800 bg-stone-50 dark:bg-stone-800/60">
                        <th class="px-5 py-3 text-left text-xs font-semibold text-stone-600 dark:text-stone-300">No</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-stone-600 dark:text-stone-300">Teks &amp; Sumber</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-stone-600 dark:text-stone-300">Status</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-stone-600 dark:text-stone-300">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/40 transition">
                        <td class="px-5 py-3.5 text-stone-600 dark:text-stone-400 tabular-nums"><?php echo e($i + 1); ?></td>
                        <td class="px-5 py-3.5 text-stone-700 dark:text-stone-300 max-w-xs">
                            <div class="truncate font-medium text-stone-900 dark:text-stone-100"><?php echo e(Str::limit($k['teks'], 60)); ?></div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($k['quoted_by'])): ?>
                                <div class="text-xs text-stone-600 dark:text-stone-400 mt-0.5">Sumber: <?php echo e($k['quoted_by']); ?></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <button type="button" wire:click="toggleStatus(<?php echo e($k['id']); ?>)" wire:loading.attr="disabled" wire:loading.class="opacity-60 cursor-wait" class="min-h-[36px] px-3 py-1 text-xs font-medium rounded-lg cursor-pointer transition <?php echo e($k['status'] == '1' ? 'bg-emerald-50 dark:bg-emerald-950/70 text-emerald-800 dark:text-emerald-300 hover:bg-emerald-100 dark:hover:bg-emerald-900/60' : 'bg-red-50 dark:bg-red-950/50 text-red-800 dark:text-red-300 hover:bg-red-100 dark:hover:bg-red-900/60'); ?>">
                                <?php echo e($k['status'] == '1' ? 'Aktif' : 'Nonaktif'); ?>

                            </button>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <div class="inline-flex items-center gap-2">
                                <button type="button" @click="editMode = true; item = { id: <?php echo e($k['id']); ?>, arab: <?php echo \Illuminate\Support\Js::from($k['arab'] ?? '')->toHtml() ?>, teks: <?php echo \Illuminate\Support\Js::from($k['teks'])->toHtml() ?>, quoted_by: <?php echo \Illuminate\Support\Js::from($k['quoted_by'] ?? '')->toHtml() ?>, masa_tayang: '<?php echo e($k['masa_tayang'] ?? '0'); ?>', tgl_mulai: '<?php echo e($k['tgl_mulai'] ?? ''); ?>', tgl_selesai: '<?php echo e($k['tgl_selesai'] ?? ''); ?>', durasi: <?php echo e($k['durasi'] ?? 10); ?>, status: '<?php echo e($k['status']); ?>' }; modal = true" class="min-h-[36px] px-3 py-1.5 bg-amber-700 text-white text-xs font-medium rounded-lg hover:bg-amber-800 transition">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5 inline -mt-0.5"></i> Edit
                                </button>
                                <form method="POST" action="<?php echo e(route('konten-tengah.destroy', $k['id'])); ?>" class="inline" data-confirm="Yakin hapus?">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="min-h-[36px] px-3 py-1.5 bg-red-700 text-white text-xs font-medium rounded-lg hover:bg-red-800 transition">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5 inline -mt-0.5"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr><td colspan="4" class="px-5 py-12 text-center">
                        <div class="flex flex-col items-center text-stone-600 dark:text-stone-400">
                            <i data-lucide="inbox" class="w-10 h-10 mb-2"></i>
                            <p class="text-sm font-medium">Belum ada konten tengah</p>
                            <p class="text-xs mt-1">Tambahkan ayat, hadits, atau pengumuman untuk area tengah layar.</p>
                            <button type="button" @click="editMode = false; item = {}; modal = true" class="mt-3 px-3.5 py-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium rounded-lg transition">Tambah Konten</button>
                        </div>
                    </td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="modal" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-stone-950/60 p-4" @click.self="modal = false" role="dialog" aria-modal="true">
        <div x-show="modal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
            class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto" @click.stop>
            <div class="flex items-center justify-between px-5 py-4 border-b border-stone-100 dark:border-stone-800">
                <h3 class="text-base font-semibold text-stone-900 dark:text-stone-100" x-text="editMode ? 'Edit Konten Tengah' : 'Tambah Konten Tengah'"></h3>
                <button type="button" @click="modal = false" aria-label="Tutup" class="min-h-[36px] min-w-[36px] flex items-center justify-center text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-800 transition">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form :action="editMode ? '<?php echo e(url('/konten-tengah')); ?>/' + item.id : '<?php echo e(route('konten-tengah.store')); ?>'" method="POST">
                <?php echo csrf_field(); ?>
                <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>
                <input type="hidden" name="posisi" value="1">
                <div class="px-5 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Teks Arab <span class="text-stone-600 dark:text-stone-400 font-normal">(opsional)</span></label>
                        <textarea name="arab" rows="2" x-text="editMode ? item.arab : ''" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-right text-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition" dir="rtl"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Teks</label>
                        <textarea name="teks" rows="3" required x-text="editMode ? item.teks : ''" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Quoted By / Sumber <span class="text-stone-600 dark:text-stone-400 font-normal">(opsional)</span></label>
                        <input type="text" name="quoted_by" :value="editMode ? item.quoted_by : ''" placeholder="misal: HR. Bukhari, QS. Al-Baqarah: 183" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Masa Tayang</label>
                        <select name="masa_tayang" x-effect="$el.value = (editMode && item.masa_tayang) ? item.masa_tayang : '0'" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                            <option value="0">Setiap Hari</option>
                            <option value="1">Senin - Kamis</option>
                            <option value="2">Jumat - Minggu</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Tgl Mulai</label>
                            <input type="date" name="tgl_mulai" :value="editMode ? item.tgl_mulai : ''" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Tgl Selesai</label>
                            <input type="date" name="tgl_selesai" :value="editMode ? item.tgl_selesai : ''" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Durasi (detik)</label>
                            <input type="number" name="durasi" :value="editMode ? item.durasi : 10" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm tabular-nums focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Status</label>
                            <select name="status" x-effect="$el.value = (editMode && item.status) ? item.status : '1'" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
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
<?php /**PATH C:\laragon\www\jammasjid\resources\views/livewire/konten-tengah.blade.php ENDPATH**/ ?>