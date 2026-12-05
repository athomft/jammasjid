<?php

namespace App\Http\Controllers;

use App\Models\PerwaktuShalat;
use App\Services\PrayerTimeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerwaktuShalatController extends Controller
{
    public function index(): View
    {
        $data = PerwaktuShalat::all();
        return view('admin.pengaturan.perwaktu_shalat', compact('data'));
    }

    public function edit(PerwaktuShalat $perwaktuShalat): View
    {
        return view('admin.pengaturan.perwaktu_shalat_form', ['data' => $perwaktuShalat]);
    }

    public function update(Request $request, PerwaktuShalat $perwaktuShalat, PrayerTimeService $prayerTimeService): RedirectResponse
    {
        $validated = $request->validate([
            'jeda_iqomah' => 'nullable|integer|min:0',
            'jeda_layar_mati' => 'nullable|integer|min:0',
            'penyesuaian' => 'nullable|integer',
        ]);

        $perwaktuShalat->update($validated);
        $prayerTimeService->clearCache();

        return redirect()->route('pengaturan.perwaktu-shalat')->with('success', 'Penyesuaian waktu berhasil diupdate');
    }
}
