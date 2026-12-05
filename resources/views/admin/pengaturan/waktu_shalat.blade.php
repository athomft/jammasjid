@extends('admin.layout')
@section('title', 'Pengaturan Waktu Shalat')
@section('content')
@if ($errors->any())
    <div class="mb-4 p-3 rounded-lg bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-sm text-red-800 dark:text-red-300">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="bg-white dark:bg-stone-900 rounded-xl border border-stone-200 dark:border-stone-800 overflow-hidden">
    <div class="px-5 py-4 border-b border-stone-100 dark:border-stone-800">
        <h2 class="text-sm font-semibold text-stone-800 dark:text-stone-200">Koordinat &amp; Perhitungan Waktu Shalat</h2>
        <p class="text-xs text-stone-600 dark:text-stone-400 mt-1">Digunakan untuk kalkulasi jadwal shalat pada tampilan utama.</p>
    </div>
    <form method="POST" action="{{ route('pengaturan.waktu-shalat.update') }}">
        @csrf
        <div class="px-5 py-4 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Latitude</label>
                    <input type="text" name="latitude" value="{{ old('latitude', $setting->latitude ?? '') }}" required class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm tabular-nums focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Longitude</label>
                    <input type="text" name="longitude" value="{{ old('longitude', $setting->longitude ?? '') }}" required class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm tabular-nums focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Ketinggian Laut (m)</label>
                    <input type="text" name="ketinggian_laut" value="{{ old('ketinggian_laut', $setting->ketinggian_laut ?? '0') }}" required class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm tabular-nums focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Zona Waktu (UTC+)</label>
                    <input type="text" name="time_zone" value="{{ old('time_zone', $setting->time_zone ?? '7') }}" required class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm tabular-nums focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Sudut Fajar (&deg;)</label>
                    <input type="text" name="sudut_fajar" value="{{ old('sudut_fajar', $setting->sudut_fajar ?? '20') }}" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm tabular-nums focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Sudut Malam (&deg;)</label>
                    <input type="text" name="sudut_malam" value="{{ old('sudut_malam', $setting->sudut_malam ?? '18') }}" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm tabular-nums focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-stone-700 dark:text-stone-300 mb-1.5">Mazhab (Faktor Bayangan Asar)</label>
                <select name="mazhab" class="w-full px-3 py-2 border border-stone-300 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                    <option value="1" {{ old('mazhab', $setting->mazhab ?? '1') == '1' ? 'selected' : '' }}>Syafii / Maliki / Hambali (bayangan + 1x)</option>
                    <option value="2" {{ old('mazhab', $setting->mazhab ?? '1') == '2' ? 'selected' : '' }}>Hanafi (bayangan + 2x)</option>
                </select>
            </div>
        </div>
        <div class="px-5 py-4 border-t border-stone-100 dark:border-stone-800 bg-stone-50 dark:bg-stone-800/50">
            <button type="submit" class="min-h-[40px] px-5 py-2 text-sm font-medium text-white bg-blue-700 rounded-lg hover:bg-blue-800 transition">Simpan</button>
        </div>
    </form>
</div>
@endsection
