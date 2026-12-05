<?php

namespace App\Http\Controllers;

use App\Models\WaktuShalatSetting;
use App\Services\PrayerTimeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WaktuShalatSettingController extends Controller
{
    public function index(): View
    {
        $setting = WaktuShalatSetting::first();

        return view('admin.pengaturan.waktu_shalat', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $setting = WaktuShalatSetting::first();
        if (! $setting) {
            return redirect()->route('pengaturan.waktu-shalat')->with('error', 'Data pengaturan tidak ditemukan');
        }

        $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'ketinggian_laut' => ['required', 'numeric', 'min:0'],
            'sudut_fajar' => ['required', 'numeric', 'between:0,90'],
            'sudut_malam' => ['required', 'numeric', 'between:0,90'],
            'time_zone' => ['required', 'numeric', 'between:-12,14'],
            'mazhab' => ['required', 'numeric', 'between:1,2'],
        ]);

        $setting->update([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'ketinggian_laut' => $request->ketinggian_laut,
            'sudut_fajar' => $request->sudut_fajar,
            'sudut_malam' => $request->sudut_malam,
            'time_zone' => $request->time_zone,
            'mazhab' => $request->mazhab,
            'updated_by' => auth()->id(),
        ]);

        app(PrayerTimeService::class)->clearCache();

        return redirect()->route('pengaturan.waktu-shalat')->with('success', 'Data waktu shalat berhasil diupdate');
    }
}
