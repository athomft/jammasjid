<div class="bg-white dark:bg-stone-900 rounded-xl border border-stone-200 dark:border-stone-800 overflow-hidden">
    <div class="px-4 sm:px-5 py-4 border-b border-stone-100 dark:border-stone-800 flex flex-wrap justify-between items-center gap-2">
        <h2 class="text-sm font-semibold text-stone-800 dark:text-stone-200">Jadwal Imam <span class="text-stone-600 dark:text-stone-400 font-normal">(Klik sel untuk edit)</span></h2>
        <div class="flex gap-2 items-center">
            <span wire:loading class="text-xs text-stone-600 dark:text-stone-400">Menyimpan...</span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($savedMessage): ?>
                <span class="inline-flex items-center gap-1.5 text-sm text-emerald-800 dark:text-emerald-300 font-medium" x-data x-text="$store.flash" x-init="$wire.on('flash-message', msg => { $store.flash = msg; setTimeout(() => $store.flash = '', 3000); })">
                </span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <?php
                    $waktuLabels = [
                        'subuh' => 'Subuh',
                        'dzuhur' => 'Zuhur',
                        'ashar' => 'Asar',
                        'maghrib' => 'Magrib',
                        'isya' => 'Isya',
                    ];
                ?>
                <tr class="border-b border-stone-100 dark:border-stone-800 bg-stone-50 dark:bg-stone-800/60">
                    <th class="px-5 py-3 text-left text-xs font-semibold text-stone-600 dark:text-stone-300">Hari</th>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $waktus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <th class="px-5 py-3 text-center text-xs font-semibold text-stone-600 dark:text-stone-300"><?php echo e($waktuLabels[$w] ?? ucfirst($w)); ?></th>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100 dark:divide-stone-800">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hari => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/40 transition">
                    <td class="px-5 py-3 font-medium text-stone-900 dark:text-stone-100 capitalize"><?php echo e($hari); ?></td>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $waktus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <td class="px-5 py-3 text-center">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($editing === $hari && $editField === $w): ?>
                            <select wire:model="editValue" wire:keydown.enter="saveEdit('<?php echo e($hari); ?>', '<?php echo e($w); ?>')" wire:keydown.escape="cancelEdit" class="w-full px-2 py-1.5 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm text-center focus:ring-2 focus:ring-blue-600 transition" wire:focus>
                                <option value="">-</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $petugasList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($p['id']); ?>"><?php echo e($p['nama']); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                            <div class="mt-1.5 flex gap-1 justify-center">
                                <button type="button" wire:click="saveEdit('<?php echo e($hari); ?>', '<?php echo e($w); ?>')" wire:loading.attr="disabled" wire:loading.class="opacity-60 cursor-wait" class="px-2.5 py-1 bg-blue-700 text-white text-xs font-medium rounded-lg hover:bg-blue-800 transition">Simpan</button>
                                <button type="button" wire:click="cancelEdit" wire:loading.attr="disabled" class="px-2.5 py-1 bg-stone-200 dark:bg-stone-700 text-stone-700 dark:text-stone-200 text-xs font-medium rounded-lg hover:bg-stone-300 dark:hover:bg-stone-600 transition">Batal</button>
                            </div>
                        <?php else: ?>
                            <button type="button" wire:click="startEdit('<?php echo e($hari); ?>', '<?php echo e($w); ?>', '<?php echo e($row[$w] ?? ''); ?>')" wire:loading.attr="disabled" class="w-full min-h-[36px] px-2.5 py-1.5 text-xs font-medium rounded-lg cursor-pointer transition bg-blue-50 dark:bg-blue-950/70 hover:bg-blue-100 dark:hover:bg-blue-900/60 text-blue-800 dark:text-blue-300">
                                <?php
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
                                ?>
                                <?php echo e($petugasName); ?>

                            </button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </td>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php /**PATH C:\laragon\www\jammasjid\resources\views/livewire/jadwal-imam.blade.php ENDPATH**/ ?>