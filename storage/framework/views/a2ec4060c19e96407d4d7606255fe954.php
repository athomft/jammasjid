<?php $__env->startSection('title', 'Petugas Jumat'); ?>
<?php $__env->startSection('content'); ?>
<div x-data="{ modal: false, editMode: false, item: {} }" @keydown.escape.window="modal = false">
    <div class="bg-white dark:bg-stone-900 rounded-xl border border-stone-200 dark:border-stone-800 overflow-hidden">
        <div class="px-4 sm:px-5 py-4 border-b border-stone-100 dark:border-stone-800 flex flex-wrap justify-between items-center gap-3">
            <h2 class="text-sm font-semibold text-stone-800 dark:text-stone-200">Daftar Petugas Jumat</h2>
            <button type="button" @click="editMode = false; item = {}; modal = true" class="min-h-[40px] inline-flex items-center gap-1.5 px-4 py-2 bg-blue-700 text-white text-sm font-medium rounded-lg hover:bg-blue-800 transition">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-100 dark:border-stone-800 bg-stone-50 dark:bg-stone-800/60">
                        <th class="px-5 py-3 w-14 text-left text-xs font-semibold text-stone-600 dark:text-stone-300">No</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-stone-600 dark:text-stone-300 whitespace-nowrap">Tanggal</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-stone-600 dark:text-stone-300">Petugas</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-stone-600 dark:text-stone-300 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/40 transition">
                        <td class="px-5 py-3.5 w-14 whitespace-nowrap align-top text-stone-600 dark:text-stone-400 tabular-nums"><?php echo e($i + 1); ?></td>
                        <td class="px-5 py-3.5 whitespace-nowrap align-top font-medium text-stone-900 dark:text-stone-100 tabular-nums"><?php echo e($p->tanggal ? \Carbon\Carbon::parse($p->tanggal)->translatedFormat('d M Y') : '-'); ?></td>
                        <td class="px-5 py-3.5 align-top">
                            <dl class="space-y-1 text-sm">
                                <div class="flex flex-wrap items-baseline gap-x-2">
                                    <dt class="text-stone-600 dark:text-stone-400 min-w-[76px]">Khatib:</dt>
                                    <dd class="font-medium text-stone-900 dark:text-stone-100"><?php echo e($p->khatibPetugas->nama ?? '-'); ?></dd>
                                </div>
                                <div class="flex flex-wrap items-baseline gap-x-2">
                                    <dt class="text-stone-600 dark:text-stone-400 min-w-[76px]">Imam:</dt>
                                    <dd class="font-medium text-stone-900 dark:text-stone-100"><?php echo e($p->imamPetugas->nama ?? '-'); ?></dd>
                                </div>
                                <div class="flex flex-wrap items-baseline gap-x-2">
                                    <dt class="text-stone-600 dark:text-stone-400 min-w-[76px]">Muadzin:</dt>
                                    <dd class="font-medium text-stone-900 dark:text-stone-100"><?php echo e($p->muadzin1Petugas->nama ?? '-'); ?></dd>
                                </div>
                                <div class="flex flex-wrap items-baseline gap-x-2">
                                    <dt class="text-stone-600 dark:text-stone-400 min-w-[76px]">Bilal:</dt>
                                    <dd class="font-medium text-stone-900 dark:text-stone-100"><?php echo e($p->muadzin2Petugas->nama ?? '-'); ?></dd>
                                </div>
                            </dl>
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap align-top text-center">
                            <div class="inline-flex items-center gap-2">
                                <button type="button" @click="editMode = true; item = { id: <?php echo e($p->id); ?>, tanggal: '<?php echo e($p->tanggal ? \Carbon\Carbon::parse($p->tanggal)->format('Y-m-d') : ''); ?>', khatib: '<?php echo e($p->khatib); ?>', imam: '<?php echo e($p->imam); ?>', muadzin_1: '<?php echo e($p->muadzin_1); ?>', muadzin_2: '<?php echo e($p->muadzin_2 ?? ''); ?>' }; modal = true" class="min-h-[36px] inline-flex items-center gap-1.5 whitespace-nowrap px-3 py-1.5 bg-amber-700 text-white text-xs font-medium rounded-lg hover:bg-amber-800 transition">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit
                                </button>
                                <form method="POST" action="<?php echo e(route('petugas-jumat.destroy', $p->id)); ?>" class="inline" data-confirm="Yakin hapus?">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="min-h-[36px] inline-flex items-center gap-1.5 whitespace-nowrap px-3 py-1.5 bg-red-700 text-white text-xs font-medium rounded-lg hover:bg-red-800 transition">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr><td colspan="4" class="px-5 py-12 text-center">
                        <div class="flex flex-col items-center text-stone-600 dark:text-stone-400">
                            <i data-lucide="inbox" class="w-10 h-10 mb-2"></i>
                            <p class="text-sm font-medium">Belum ada jadwal petugas Jumat</p>
                            <p class="text-xs mt-1">Tambahkan jadwal khatib, imam, muadzin, dan bilal untuk Jumat mendatang.</p>
                            <button type="button" @click="editMode = false; item = {}; modal = true" class="mt-3 px-3.5 py-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium rounded-lg transition">Tambah Petugas Jumat</button>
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
                <h3 class="text-base font-semibold text-stone-900 dark:text-stone-100" x-text="editMode ? 'Edit Petugas Jumat' : 'Tambah Petugas Jumat'"></h3>
                <button type="button" @click="modal = false" aria-label="Tutup" class="min-h-[36px] min-w-[36px] flex items-center justify-center text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100 rounded-lg hover:bg-stone-100 dark:hover:bg-stone-800 transition">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form :action="editMode ? '<?php echo e(url('/petugas-jumat')); ?>/' + item.id : '<?php echo e(route('petugas-jumat.store')); ?>'" method="POST">
                <?php echo csrf_field(); ?>
                <template x-if="editMode"><input type="hidden" name="_method" value="PUT"></template>
                <div class="px-5 py-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Tanggal</label>
                        <input type="date" name="tanggal" :value="editMode ? item.tanggal : ''" required class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Khatib</label>
                            <select name="khatib" x-effect="$el.value = (editMode && item.khatib) ? item.khatib : ''" required class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                                <option value="">-- Pilih --</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $petugas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($pt->id); ?>"><?php echo e($pt->nama); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Imam</label>
                            <select name="imam" x-effect="$el.value = (editMode && item.imam) ? item.imam : ''" required class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                                <option value="">-- Pilih --</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $petugas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($pt->id); ?>"><?php echo e($pt->nama); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Muadzin</label>
                            <select name="muadzin_1" x-effect="$el.value = (editMode && item.muadzin_1) ? item.muadzin_1 : ''" required class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                                <option value="">-- Pilih --</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $petugas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($pt->id); ?>"><?php echo e($pt->nama); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Bilal</label>
                            <select name="muadzin_2" x-effect="$el.value = (editMode && item.muadzin_2) ? item.muadzin_2 : ''" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                                <option value="">-- Pilih --</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $petugas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($pt->id); ?>"><?php echo e($pt->nama); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\jammasjid\resources\views/admin/petugas_jumat/index.blade.php ENDPATH**/ ?>