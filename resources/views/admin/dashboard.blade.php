@extends('admin.layout')
@section('title', 'Dashboard')
@section('subtitle', $masjid?->nama ?? 'Ringkasan operasional dan pratinjau layar masjid')
@section('content')
@php
    $waktuList = [
        'subuh' => 'Subuh',
        'terbit' => 'Terbit',
        'dzuhur' => 'Zuhur',
        'ashar' => 'Asar',
        'maghrib' => 'Magrib',
        'isya' => 'Isya',
    ];
    $displayMode = 'Layar Polos';
    if (($general['Black Screen'] ?? '0') === '1') {
        $displayMode = 'Black Screen Aktif';
    } elseif (($general['Background Video'] ?? '0') === '1') {
        $displayMode = 'Background Video';
    } elseif (($general['Background'] ?? '0') === '1') {
        $displayMode = 'Background Gambar';
    }
@endphp

<div class="space-y-6" x-data="{ previewUrl: '/' }">
    {{-- Jadwal Shalat Hari Ini --}}
    <section class="bg-white dark:bg-stone-900 rounded-xl border border-stone-200 dark:border-stone-800 p-4 sm:p-5">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Jadwal Shalat Hari Ini</h2>
                <p class="text-xs text-stone-600 dark:text-stone-400 mt-0.5">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
            </div>
            <a href="{{ route('pengaturan.perwaktu-shalat') }}" class="text-xs font-medium text-blue-800 dark:text-blue-300 hover:underline">
                Atur penyesuaian
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            @foreach($waktuList as $key => $label)
                <div class="rounded-lg border border-stone-200 dark:border-stone-800 bg-stone-50 dark:bg-stone-800/60 px-3.5 py-2.5">
                    <p class="text-xs font-medium text-stone-600 dark:text-stone-400">{{ $label }}</p>
                    <p class="text-lg font-bold text-stone-900 dark:text-stone-100 tabular-nums mt-0.5">{{ substr($jadwalShalat[$key] ?? '--:--', 0, 5) }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Ringkasan Operasional --}}
    <div class="space-y-6">
        <section class="bg-white dark:bg-stone-900 rounded-xl border border-stone-200 dark:border-stone-800 p-4 sm:p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Kajian Terdekat</h2>
                    <a href="{{ route('jadwal-kajian.index') }}" class="text-xs font-medium text-blue-800 dark:text-blue-300 hover:underline">Kelola kajian</a>
                </div>
                @if($kajianTerdekat)
                    <p class="text-base font-semibold text-stone-900 dark:text-stone-100">{{ $kajianTerdekat->materi ?: 'Materi belum diisi' }}</p>
                    <dl class="mt-3 space-y-1.5 text-sm">
                        <div class="flex flex-wrap items-baseline gap-x-2">
                            <dt class="text-stone-600 dark:text-stone-400">Penceramah:</dt>
                            <dd class="font-medium text-stone-900 dark:text-stone-100">{{ $kajianTerdekat->ustadz_custom ?: ($kajianTerdekat->petugas->nama ?? '-') }}</dd>
                        </div>
                        <div class="flex flex-wrap items-baseline gap-x-2">
                            <dt class="text-stone-600 dark:text-stone-400">Jadwal:</dt>
                            <dd class="font-medium text-stone-900 dark:text-stone-100 tabular-nums">
                                {{ $kajianTerdekat->tanggal ? \Carbon\Carbon::parse($kajianTerdekat->tanggal)->translatedFormat('d M Y') : 'Rutin' }}
                                @if($kajianTerdekat->waktu)
                                    ({{ $kajianTerdekat->waktu }})
                                @endif
                            </dd>
                        </div>
                    </dl>
                @else
                    <p class="text-sm text-stone-600 dark:text-stone-400">Belum ada jadwal kajian mendatang.</p>
                    <a href="{{ route('jadwal-kajian.index') }}" class="mt-3 inline-flex items-center gap-1.5 px-3.5 py-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium rounded-lg transition">
                        Tambah jadwal kajian
                    </a>
                @endif
            </div>
        </section>

        <section class="bg-white dark:bg-stone-900 rounded-xl border border-stone-200 dark:border-stone-800 p-4 sm:p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Petugas Jumat Terdekat</h2>
                    <a href="{{ route('petugas-jumat.index') }}" class="text-xs font-medium text-blue-800 dark:text-blue-300 hover:underline">Atur petugas Jumat</a>
                </div>
                @if($petugasJumatTerdekat)
                    <p class="text-sm font-medium text-blue-800 dark:text-blue-300 tabular-nums mb-3">
                        {{ \Carbon\Carbon::parse($petugasJumatTerdekat->tanggal)->translatedFormat('l, d F Y') }}
                    </p>
                    <dl class="space-y-1.5 text-sm">
                        <div class="flex flex-wrap items-baseline gap-x-2">
                            <dt class="text-stone-600 dark:text-stone-400 min-w-[76px]">Khatib:</dt>
                            <dd class="font-medium text-stone-900 dark:text-stone-100">{{ $petugasJumatTerdekat->khatibPetugas->nama ?? '-' }}</dd>
                        </div>
                        <div class="flex flex-wrap items-baseline gap-x-2">
                            <dt class="text-stone-600 dark:text-stone-400 min-w-[76px]">Imam:</dt>
                            <dd class="font-medium text-stone-900 dark:text-stone-100">{{ $petugasJumatTerdekat->imamPetugas->nama ?? '-' }}</dd>
                        </div>
                        <div class="flex flex-wrap items-baseline gap-x-2">
                            <dt class="text-stone-600 dark:text-stone-400 min-w-[76px]">Muadzin:</dt>
                            <dd class="font-medium text-stone-900 dark:text-stone-100">{{ $petugasJumatTerdekat->muadzin1Petugas->nama ?? '-' }}</dd>
                        </div>
                        <div class="flex flex-wrap items-baseline gap-x-2">
                            <dt class="text-stone-600 dark:text-stone-400 min-w-[76px]">Bilal:</dt>
                            <dd class="font-medium text-stone-900 dark:text-stone-100">{{ $petugasJumatTerdekat->muadzin2Petugas->nama ?? '-' }}</dd>
                        </div>
                    </dl>
                @else
                    <p class="text-sm text-stone-600 dark:text-stone-400">Belum ada jadwal petugas Jumat mendatang.</p>
                    <a href="{{ route('petugas-jumat.index') }}" class="mt-3 inline-flex items-center gap-1.5 px-3.5 py-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium rounded-lg transition">
                        Atur petugas Jumat
                    </a>
                @endif
            </div>
        </section>
    </div>

    {{-- Preview Tampilan Depan --}}
    <section class="bg-white dark:bg-stone-900 rounded-xl border border-stone-200 dark:border-stone-800 overflow-hidden">
        <div class="px-4 sm:px-5 py-4 border-b border-stone-100 dark:border-stone-800 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Preview Tampilan Depan</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 bg-blue-50 dark:bg-blue-950/70 text-blue-800 dark:text-blue-300 text-xs font-medium rounded-full">
                    {{ $displayMode }}
                </span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <div class="flex flex-wrap items-center gap-1 bg-stone-100 dark:bg-stone-800 rounded-lg p-1">
                    <button type="button" @click="previewUrl = '/'" :class="previewUrl == '/' ? 'bg-white dark:bg-stone-900 shadow-sm text-stone-900 dark:text-stone-100' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100'" class="min-h-[36px] px-3 py-1.5 text-xs font-medium rounded-md transition">Depan</button>
                    <button type="button" @click="previewUrl = '/adzan/subuh'" :class="previewUrl == '/adzan/subuh' ? 'bg-white dark:bg-stone-900 shadow-sm text-stone-900 dark:text-stone-100' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100'" class="min-h-[36px] px-3 py-1.5 text-xs font-medium rounded-md transition">Adzan</button>
                    <button type="button" @click="previewUrl = '/iqomah/subuh'" :class="previewUrl == '/iqomah/subuh' ? 'bg-white dark:bg-stone-900 shadow-sm text-stone-900 dark:text-stone-100' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100'" class="min-h-[36px] px-3 py-1.5 text-xs font-medium rounded-md transition">Iqomah</button>
                    <button type="button" @click="previewUrl = '/jumat'" :class="previewUrl == '/jumat' ? 'bg-white dark:bg-stone-900 shadow-sm text-stone-900 dark:text-stone-100' : 'text-stone-600 dark:text-stone-400 hover:text-stone-900 dark:hover:text-stone-100'" class="min-h-[36px] px-3 py-1.5 text-xs font-medium rounded-md transition">Jumat</button>
                </div>
                <button type="button" @click="document.getElementById('preview-frame').contentWindow.location.reload()" class="min-h-[36px] inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-stone-700 dark:text-stone-200 bg-stone-100 dark:bg-stone-800 rounded-lg hover:bg-stone-200 dark:hover:bg-stone-700 transition">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> Refresh
                </button>
            </div>
        </div>
        <div class="bg-stone-950 p-3 sm:p-6 flex items-start justify-center h-[320px] sm:h-[460px] lg:h-[580px]">
            <iframe id="preview-frame" title="Preview Tampilan Depan Jam Masjid" :src="previewUrl" class="w-full h-full rounded-lg shadow-xl border border-stone-800" style="pointer-events: none;" scrolling="no"></iframe>
        </div>
    </section>
</div>
@endsection
