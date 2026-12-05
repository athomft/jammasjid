@extends('admin.layout')
@section('title', 'Pengaturan Masjid')
@section('content')
<div class="bg-white dark:bg-stone-900 rounded-xl border border-stone-200 dark:border-stone-800 overflow-hidden">
    <div class="px-5 py-4 border-b border-stone-100 dark:border-stone-800">
        <h2 class="text-sm font-semibold text-stone-800 dark:text-stone-200">Informasi Masjid</h2>
    </div>
    <form method="POST" action="{{ route('pengaturan.masjid.update') }}">
        @csrf
        <div class="px-5 py-4 space-y-4">
            <div>
                <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Nama Masjid</label>
                <input type="text" name="nama" value="{{ old('nama', $masjid->nama ?? '') }}" required class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Alamat</label>
                <textarea name="alamat" rows="3" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">{{ old('alamat', $masjid->alamat ?? '') }}</textarea>
            </div>
        </div>
        <div class="px-5 py-4 border-t border-stone-100 dark:border-stone-800 bg-stone-50 dark:bg-stone-800/50">
            <button type="submit" class="min-h-[40px] px-5 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 transition">Simpan</button>
        </div>
    </form>
</div>
@endsection
