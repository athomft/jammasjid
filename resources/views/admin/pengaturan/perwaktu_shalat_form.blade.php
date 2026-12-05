@extends('admin.layout')
@section('title', 'Edit ' . $data->nama)
@section('content')
<div class="bg-white dark:bg-stone-900 rounded-xl border border-stone-200 dark:border-stone-800 overflow-hidden">
    <div class="px-5 py-4 border-b border-stone-100 dark:border-stone-800">
        <h2 class="text-sm font-semibold text-stone-800 dark:text-stone-200">Pengaturan {{ $data->nama }}</h2>
    </div>
    <form method="POST" action="{{ route('pengaturan.perwaktu-shalat.update', $data->id) }}">
        @csrf
        <div class="px-5 py-4 space-y-4">
            <div>
                <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Waktu</label>
                <input type="text" value="{{ $data->nama }}" disabled class="w-full px-3 py-2 border border-stone-200 dark:border-stone-700 rounded-lg bg-stone-100 dark:bg-stone-800/60 text-stone-700 dark:text-stone-300 text-sm">
            </div>
            @if($data->jeda_iqomah !== null || $data->id <= 5)
            <div>
                <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Jeda Iqomah (menit)</label>
                <input type="number" name="jeda_iqomah" value="{{ $data->jeda_iqomah }}" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm tabular-nums focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                <p class="text-xs text-stone-600 dark:text-stone-400 mt-1">Dihitung dari mulai Adzan.</p>
            </div>
            @endif
            @if($data->jeda_layar_mati !== null)
            <div>
                <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Jeda Layar Mati (menit)</label>
                <input type="number" name="jeda_layar_mati" value="{{ $data->jeda_layar_mati }}" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm tabular-nums focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                <p class="text-xs text-stone-600 dark:text-stone-400 mt-1">Dihitung dari mulai Iqomah.</p>
            </div>
            @endif
            <div>
                <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Penyesuaian Waktu {{ $data->nama == 'Hijriah' ? '(Hari)' : '(Menit)' }}</label>
                <input type="text" name="penyesuaian" value="{{ $data->penyesuaian }}" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm tabular-nums focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                <p class="text-xs text-stone-600 dark:text-stone-400 mt-1">Tambah atau kurangi dari standar. Contoh: +2 atau -1.</p>
            </div>
        </div>
        <div class="flex items-center gap-2 px-5 py-4 border-t border-stone-100 dark:border-stone-800 bg-stone-50 dark:bg-stone-800/50">
            <a href="{{ route('pengaturan.perwaktu-shalat') }}" class="min-h-[40px] inline-flex items-center px-4 py-2 text-sm font-medium border border-stone-300 dark:border-stone-700 rounded-lg bg-white dark:bg-stone-800 text-stone-700 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-700 transition">Kembali</a>
            <button type="submit" class="min-h-[40px] px-5 py-2 text-sm font-medium bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition">Simpan</button>
        </div>
    </form>
</div>
@endsection
