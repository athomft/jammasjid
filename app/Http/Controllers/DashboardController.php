<?php

namespace App\Http\Controllers;

use App\Models\GeneralSetting;
use App\Models\JadwalKajian;
use App\Models\Masjid;
use App\Models\PetugasJumat;
use App\Services\PrayerTimeService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(PrayerTimeService $prayerTimeService): View
    {
        $masjid = Masjid::first();
        $jadwalShalat = $prayerTimeService->calculate();

        $kajianTerdekat = JadwalKajian::with('petugas')
            ->where(fn ($q) => $q->whereNull('tanggal')->orWhere('tanggal', '>=', today()))
            ->orderByRaw('tanggal IS NULL, tanggal ASC')
            ->first();

        $petugasJumatTerdekat = PetugasJumat::with(['khatibPetugas', 'imamPetugas', 'muadzin1Petugas', 'muadzin2Petugas'])
            ->where('tanggal', '>=', today())
            ->orderBy('tanggal', 'asc')
            ->first();

        $general = GeneralSetting::pluck('status', 'nama')->toArray();

        return view('admin.dashboard', compact(
            'masjid',
            'jadwalShalat',
            'kajianTerdekat',
            'petugasJumatTerdekat',
            'general'
        ));
    }
}
