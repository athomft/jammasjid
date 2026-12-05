<!DOCTYPE html>
<html lang="id" x-data="darkMode()">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Jam Masjid'); ?> - Admin</title>
    <script>
        if (localStorage.getItem('dark') === 'true' || (!('dark' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/front.js']); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>
<body class="bg-stone-50 dark:bg-stone-950 text-stone-900 dark:text-stone-100 antialiased">
    <?php
        $navMenu = [
            ['route' => 'dashboard', 'pattern' => 'dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
            ['route' => 'users.index', 'pattern' => 'users.*', 'icon' => 'users', 'label' => 'User'],
            ['route' => 'petugas.index', 'pattern' => 'petugas.*', 'icon' => 'user-check', 'label' => 'Petugas'],
            ['route' => 'konten-tengah.index', 'pattern' => 'konten-tengah.*', 'icon' => 'layout', 'label' => 'Konten Tengah'],
            ['route' => 'running-text.index', 'pattern' => 'running-text.*', 'icon' => 'type', 'label' => 'Running Text'],
            ['route' => 'petugas-jumat.index', 'pattern' => 'petugas-jumat.*', 'icon' => 'users', 'label' => 'Petugas Jumat'],
            ['route' => 'jadwal-imam.index', 'pattern' => 'jadwal-imam.*', 'icon' => 'user', 'label' => 'Jadwal Imam'],
            ['route' => 'jadwal-kajian.index', 'pattern' => 'jadwal-kajian.*', 'icon' => 'mic', 'label' => 'Jadwal Kajian'],
        ];
        $navSettings = [
            ['route' => 'pengaturan.masjid', 'params' => [], 'pattern' => 'pengaturan.masjid*', 'icon' => 'landmark', 'label' => 'Masjid'],
            ['route' => 'pengaturan.waktu-shalat', 'params' => [], 'pattern' => 'pengaturan.waktu-shalat*', 'icon' => 'sun', 'label' => 'Waktu Shalat'],
            ['route' => 'pengaturan.perwaktu-shalat', 'params' => [], 'pattern' => 'pengaturan.perwaktu-shalat*', 'icon' => 'clock', 'label' => 'Penyesuaian Waktu'],
            ['route' => 'pengaturan.general', 'params' => [], 'pattern' => 'pengaturan.general*', 'icon' => 'settings', 'label' => 'General'],
            ['route' => 'pengaturan.background', 'params' => 'picture', 'pattern' => 'pengaturan.background*', 'icon' => 'image', 'label' => 'Background'],
        ];
        $userName = trim(auth()->user()->nama ?? 'Admin');
        $nameParts = preg_split('/\s+/', $userName, -1, PREG_SPLIT_NO_EMPTY);
        $userInitials = '';
        foreach (array_slice($nameParts, 0, 2) as $part) {
            $userInitials .= mb_strtoupper(mb_substr($part, 0, 1));
        }
        $userInitials = $userInitials !== '' ? $userInitials : 'AD';
    ?>

    <div class="flex min-h-screen" x-data="{ sidebarOpen: true, mobileMenuOpen: false }" @keydown.escape.window="mobileMenuOpen = false">
        
        <aside class="hidden lg:flex bg-white dark:bg-stone-900 overflow-hidden transition-all duration-300 border-r border-stone-200 dark:border-stone-800 flex-col shrink-0" :class="sidebarOpen ? 'w-64' : 'w-0'" style="min-width: 0">
            <div class="w-64 flex-1 flex flex-col">
                <div class="px-5 py-4 border-b border-stone-100 dark:border-stone-800">
                    <h1 class="text-base font-bold tracking-tight text-blue-700 dark:text-blue-400 leading-tight">Jam Masjid</h1>
                    <p class="text-xs text-stone-600 dark:text-stone-400 mt-0.5">Admin Panel</p>
                </div>

                <nav class="flex-1 p-3 space-y-0.5 overflow-y-auto" aria-label="Navigasi Utama">
                    <p class="px-3 pt-2 pb-1.5 text-xs font-semibold text-stone-600 dark:text-stone-400">Menu</p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $navMenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <a href="<?php echo e(route($item['route'])); ?>" class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->routeIs($item['pattern']) ? 'bg-blue-50 dark:bg-blue-950/70 text-blue-800 dark:text-blue-300 font-semibold' : 'text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-800 hover:text-stone-900 dark:hover:text-stone-100'); ?>">
                            <i data-lucide="<?php echo e($item['icon']); ?>" class="w-[18px] h-[18px] shrink-0"></i> <?php echo e($item['label']); ?>

                        </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                    <p class="px-3 pt-5 pb-1.5 text-xs font-semibold text-stone-600 dark:text-stone-400">Pengaturan</p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $navSettings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <a href="<?php echo e(route($item['route'], $item['params'])); ?>" class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->routeIs($item['pattern']) ? 'bg-blue-50 dark:bg-blue-950/70 text-blue-800 dark:text-blue-300 font-semibold' : 'text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-800 hover:text-stone-900 dark:hover:text-stone-100'); ?>">
                            <i data-lucide="<?php echo e($item['icon']); ?>" class="w-[18px] h-[18px] shrink-0"></i> <?php echo e($item['label']); ?>

                        </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </nav>
            </div>
        </aside>

        
        <nav x-show="!sidebarOpen" x-cloak class="hidden lg:flex w-14 bg-white dark:bg-stone-900 border-r border-stone-200 dark:border-stone-800 flex-col items-center py-3 gap-1 shrink-0" aria-label="Navigasi Ringkas">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $navMenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a href="<?php echo e(route($item['route'])); ?>" class="p-2.5 rounded-lg transition <?php echo e(request()->routeIs($item['pattern']) ? 'bg-blue-50 dark:bg-blue-950/70 text-blue-800 dark:text-blue-300' : 'text-stone-600 dark:text-stone-400 hover:bg-stone-100 dark:hover:bg-stone-800 hover:text-stone-900 dark:hover:text-stone-100'); ?>" title="<?php echo e($item['label']); ?>" aria-label="<?php echo e($item['label']); ?>">
                    <i data-lucide="<?php echo e($item['icon']); ?>" class="w-[18px] h-[18px]"></i>
                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <div class="border-t border-stone-200 dark:border-stone-800 my-2 w-full"></div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $navSettings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <a href="<?php echo e(route($item['route'], $item['params'])); ?>" class="p-2.5 rounded-lg transition <?php echo e(request()->routeIs($item['pattern']) ? 'bg-blue-50 dark:bg-blue-950/70 text-blue-800 dark:text-blue-300' : 'text-stone-600 dark:text-stone-400 hover:bg-stone-100 dark:hover:bg-stone-800 hover:text-stone-900 dark:hover:text-stone-100'); ?>" title="<?php echo e($item['label']); ?>" aria-label="<?php echo e($item['label']); ?>">
                    <i data-lucide="<?php echo e($item['icon']); ?>" class="w-[18px] h-[18px]"></i>
                </a>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </nav>

        
        <div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 z-50 lg:hidden flex" role="dialog" aria-modal="true" aria-label="Menu Navigasi">
            <div x-show="mobileMenuOpen" x-transition:enter="transition-opacity ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-stone-950/50" @click="mobileMenuOpen = false"></div>

            <aside x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-150 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
                class="relative w-72 max-w-[85vw] bg-white dark:bg-stone-900 border-r border-stone-200 dark:border-stone-800 flex flex-col h-full shadow-xl">
                <div class="px-4 py-3.5 border-b border-stone-100 dark:border-stone-800 flex items-center justify-between">
                    <div>
                        <p class="text-base font-bold tracking-tight text-blue-700 dark:text-blue-400 leading-tight">Jam Masjid</p>
                        <p class="text-xs text-stone-600 dark:text-stone-400 mt-0.5">Admin Panel</p>
                    </div>
                    <button type="button" @click="mobileMenuOpen = false" aria-label="Tutup Menu" class="min-h-[44px] min-w-[44px] flex items-center justify-center rounded-lg text-stone-600 dark:text-stone-400 hover:bg-stone-100 dark:hover:bg-stone-800 transition">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <nav class="flex-1 p-3 space-y-1 overflow-y-auto" aria-label="Navigasi Mobile">
                    <p class="px-3 pt-2 pb-1.5 text-xs font-semibold text-stone-600 dark:text-stone-400">Menu</p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $navMenu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <a href="<?php echo e(route($item['route'])); ?>" @click="mobileMenuOpen = false" class="min-h-[44px] flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->routeIs($item['pattern']) ? 'bg-blue-50 dark:bg-blue-950/70 text-blue-800 dark:text-blue-300 font-semibold' : 'text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-800 hover:text-stone-900 dark:hover:text-stone-100'); ?>">
                            <i data-lucide="<?php echo e($item['icon']); ?>" class="w-[18px] h-[18px] shrink-0"></i> <?php echo e($item['label']); ?>

                        </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                    <p class="px-3 pt-4 pb-1.5 text-xs font-semibold text-stone-600 dark:text-stone-400">Pengaturan</p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $navSettings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <a href="<?php echo e(route($item['route'], $item['params'])); ?>" @click="mobileMenuOpen = false" class="min-h-[44px] flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->routeIs($item['pattern']) ? 'bg-blue-50 dark:bg-blue-950/70 text-blue-800 dark:text-blue-300 font-semibold' : 'text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-800 hover:text-stone-900 dark:hover:text-stone-100'); ?>">
                            <i data-lucide="<?php echo e($item['icon']); ?>" class="w-[18px] h-[18px] shrink-0"></i> <?php echo e($item['label']); ?>

                        </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </nav>
            </aside>
        </div>

        <main class="flex-1 min-w-0 flex flex-col">
            <header class="bg-white dark:bg-stone-900 border-b border-stone-200 dark:border-stone-800 px-4 sm:px-6 lg:px-8 py-3 sm:py-4 flex items-center justify-between gap-3 sticky top-0 z-30">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="mobileMenuOpen = true" class="lg:hidden min-h-[44px] px-3 inline-flex items-center gap-2 rounded-lg border border-stone-200 dark:border-stone-700 text-sm font-medium text-stone-700 dark:text-stone-200 hover:bg-stone-100 dark:hover:bg-stone-800 transition shrink-0">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                        <span>Menu</span>
                    </button>
                    <button type="button" @click="sidebarOpen = !sidebarOpen" class="hidden lg:inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg text-stone-600 dark:text-stone-400 hover:bg-stone-100 dark:hover:bg-stone-800 transition shrink-0" :title="sidebarOpen ? 'Tutup Sidebar' : 'Buka Sidebar'" :aria-label="sidebarOpen ? 'Tutup Sidebar' : 'Buka Sidebar'">
                        <span x-show="sidebarOpen"><i data-lucide="panel-left-close" class="w-5 h-5"></i></span>
                        <span x-show="!sidebarOpen" x-cloak><i data-lucide="panel-left-open" class="w-5 h-5"></i></span>
                    </button>
                    <div class="min-w-0">
                        <h1 class="text-lg sm:text-xl font-semibold text-stone-900 dark:text-stone-100 truncate"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></h1>
                        <?php if (! empty(trim($__env->yieldContent('subtitle')))): ?>
                            <p class="text-sm text-stone-600 dark:text-stone-400 mt-0.5 truncate"><?php echo $__env->yieldContent('subtitle'); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                    <button type="button" @click="toggle" class="min-h-[44px] min-w-[44px] flex items-center justify-center rounded-lg text-stone-600 dark:text-stone-400 hover:bg-stone-100 dark:hover:bg-stone-800 transition" :title="dark ? 'Mode Terang' : 'Mode Gelap'" :aria-label="dark ? 'Aktifkan Mode Terang' : 'Aktifkan Mode Gelap'">
                        <span x-show="!dark" x-cloak><i data-lucide="moon" class="w-5 h-5"></i></span>
                        <span x-show="dark" x-cloak><i data-lucide="sun" class="w-5 h-5"></i></span>
                    </button>
                    <a href="<?php echo e(route('front.index')); ?>" target="_blank" rel="noopener" title="Tampilan Depan" aria-label="Buka Tampilan Depan" class="min-h-[44px] min-w-[44px] flex items-center justify-center rounded-lg text-stone-600 dark:text-stone-400 hover:bg-stone-100 dark:hover:bg-stone-800 transition">
                        <i data-lucide="external-link" class="w-5 h-5"></i>
                    </a>
                    <div class="relative" x-data="{ userOpen: false }" @click.outside="userOpen = false" @keydown.escape.window="userOpen = false">
                        <button type="button" @click="userOpen = !userOpen" :aria-expanded="userOpen.toString()" class="min-h-[44px] flex items-center gap-2.5 px-2.5 sm:px-3 py-1.5 border-l border-stone-200 dark:border-stone-700 hover:bg-stone-100 dark:hover:bg-stone-800 transition rounded-lg">
                            <span class="w-8 h-8 rounded-full bg-blue-700 text-white text-xs font-semibold flex items-center justify-center shrink-0" aria-hidden="true"><?php echo e($userInitials); ?></span>
                            <span class="hidden sm:inline text-sm font-medium text-stone-700 dark:text-stone-200"><?php echo e($userName); ?></span>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-stone-600 dark:text-stone-400 transition-transform" :class="userOpen && 'rotate-180'"></i>
                        </button>
                        <div x-show="userOpen" x-cloak x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute right-0 mt-2 w-44 bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-700 rounded-lg shadow-lg py-1 z-50">
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full text-left min-h-[44px] px-4 py-2.5 text-sm text-red-800 dark:text-red-300 hover:bg-red-50 dark:hover:bg-red-950/50 flex items-center gap-2">
                                    <i data-lucide="log-out" class="w-4 h-4"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <div class="p-4 sm:p-6 lg:p-8 flex-1">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                    <div class="mb-6 px-4 py-3 bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-300 rounded-lg flex items-start gap-3">
                        <i data-lucide="alert-circle" class="w-5 h-5 text-red-700 dark:text-red-300 mt-0.5 shrink-0"></i>
                        <ul class="list-disc pl-5 text-sm space-y-0.5">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li><?php echo e($error); ?></li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </div>
            <footer class="border-t border-stone-200 dark:border-stone-800 bg-white dark:bg-stone-900 px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex flex-wrap items-center justify-between gap-2 text-sm text-stone-600 dark:text-stone-400">
                    <span>&copy; <?php echo e(date('Y')); ?> <strong class="font-semibold text-stone-800 dark:text-stone-200">Jam Masjid</strong>. All rights reserved.</span>
                    <span class="text-xs text-stone-600 dark:text-stone-400">v1.0.0</span>
                </div>
            </footer>
        </main>
    </div>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) window.lucide.createIcons();
        });
    </script>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('darkMode', () => ({
                dark: false,
                init() {
                    this.dark = localStorage.getItem('dark') === 'true' ||
                        (!('dark' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches);
                    if (this.dark) {
                        document.documentElement.classList.add('dark');
                    }
                    this.$watch('dark', (val) => {
                        document.documentElement.classList.toggle('dark', val);
                        this.$nextTick(() => window.lucide && window.lucide.createIcons());
                    });
                },
                toggle() {
                    this.dark = !this.dark;
                    localStorage.setItem('dark', this.dark);
                }
            }));
        });

        document.addEventListener('click', function(e) {
            const form = e.target.closest('form[data-confirm]');
            if (!form || e.target.closest('button[type="submit"]')) {
                if (form && e.target.closest('button[type="submit"]')) {
                    e.preventDefault();
                    Swal.fire({ title: form.getAttribute('data-confirm'), icon: 'warning', showCancelButton: true, confirmButtonColor: '#b91c1c', confirmButtonText: 'Ya, hapus!', cancelButtonText: 'Batal' }).then((r) => { if (r.isConfirmed) form.submit(); });
                }
            }
        });
    </script>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success') || session('error')): ?>
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2"
        class="fixed top-5 right-5 z-50 max-w-sm w-full px-4 py-3 rounded-lg shadow-lg border flex items-center gap-3
            <?php echo e(session('success') ? 'bg-emerald-50 dark:bg-emerald-950/90 border-emerald-200 dark:border-emerald-800 text-emerald-900 dark:text-emerald-200' : 'bg-red-50 dark:bg-red-950/90 border-red-200 dark:border-red-800 text-red-900 dark:text-red-200'); ?>">
        <i data-lucide="<?php echo e(session('success') ? 'check-circle' : 'alert-circle'); ?>" class="w-5 h-5 shrink-0 <?php echo e(session('success') ? 'text-emerald-700 dark:text-emerald-300' : 'text-red-700 dark:text-red-300'); ?>"></i>
        <span class="text-sm font-medium flex-1"><?php echo e(session('success') ?: session('error')); ?></span>
        <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="p-1 text-current opacity-70 hover:opacity-100 transition shrink-0">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</body>
</html>
<?php /**PATH C:\laragon\www\jammasjid\resources\views/admin/layout.blade.php ENDPATH**/ ?>