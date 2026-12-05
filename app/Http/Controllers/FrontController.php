<?php

namespace App\Http\Controllers;

use App\Models\GeneralSetting;
use App\Models\Masjid;
use App\Models\PerwaktuShalat;
use App\Services\PrayerTimeService;
use App\Support\Hari;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class FrontController extends Controller
{
    protected PrayerTimeService $prayerTimeService;

    public function __construct(PrayerTimeService $prayerTimeService)
    {
        $this->prayerTimeService = $prayerTimeService;
    }

    public function index(): View
    {
        $masjid = $this->cachedMasjid();
        $jadwal = $this->prayerTimeService->calculate();
        $general = $this->getGeneralSettings();
        $hari = Hari::key(Carbon::now());

        return view('front.layout', compact('masjid', 'jadwal', 'general', 'hari'));
    }

    public function adzan($waktu): View
    {
        $masjid = $this->cachedMasjid();
        $jadwal = $this->prayerTimeService->calculate();
        $today = date('Y-m-d');
        $waktuShalat = $today.' '.substr($jadwal[$waktu], 0, 5).':00';
        $shalat = ucfirst($waktu);
        $isJumat = false;
        $waktuSleep = null;

        if ($shalat == 'Dzuhur' && date('D') == 'Fri') {
            $shalat = 'Jumat';
            $isJumat = true;
            $jedaSetting = PerwaktuShalat::where('nama', 'jumat')->first();
            $waktuSleep = $jedaSetting ? $jedaSetting->jeda_layar_mati : null;
        }

        $konten = [
            '"Jika kalian mendengar muadzin, maka ucapkanlah seperti apa yang diucapkannya..." (HR. Muslim no. 384).',
            'Adzan '.$shalat.' akan segera tiba',
        ];

        return view('front.adzan', compact('masjid', 'waktuShalat', 'shalat', 'isJumat', 'waktuSleep', 'konten', 'jadwal'));
    }

    public function iqomah($waktu): View
    {
        $masjid = $this->cachedMasjid();
        $jadwal = $this->prayerTimeService->calculate();
        $today = date('Y-m-d');
        $waktuShalat = $today.' '.substr($jadwal[$waktu], 0, 5).':00';
        $shalat = ucfirst($waktu);

        if ($shalat == 'Dzuhur' && date('D') == 'Fri') {
            $shalat = 'Jumat';
        }

        $namaPerwaktu = ($shalat == 'Jumat') ? 'jumat' : $waktu;
        $jedaSetting = PerwaktuShalat::where('nama', $namaPerwaktu)->first();
        $jedaIqomah = $jedaSetting ? $jedaSetting->jeda_iqomah : 10;
        $jedaLayarMati = $jedaSetting ? $jedaSetting->jeda_layar_mati : 5;
        $waktuSleep = $jedaIqomah + $jedaLayarMati;

        $konten = [
            'Menjelang Iqomah '.$shalat,
            'Sesungguhnya doa yang tidak tertolak adalah doa di antara adzan dan iqomah, maka berdoalah (di waktu itu). (HR. Ahmad)',
        ];

        return view('front.iqomah', compact('masjid', 'waktuShalat', 'shalat', 'jedaIqomah', 'waktuSleep', 'konten', 'jadwal'));
    }

    public function petugasJumat(): View
    {
        $masjid = $this->cachedMasjid();
        $jadwal = $this->prayerTimeService->calculate();
        $general = $this->getGeneralSettings();
        $hari = Hari::key(Carbon::now());

        return view('front.petugas-jumat', compact('masjid', 'jadwal', 'general', 'hari'));
    }

    public function blackscreen(): View
    {
        return view('front.blackscreen');
    }

    private function cachedMasjid(): ?Masjid
    {
        $attributes = Cache::remember('front.masjid.v2', 60, function () {
            $masjid = Masjid::first();

            return $masjid?->getAttributes();
        });

        if (! $attributes) {
            return null;
        }

        return (new Masjid)->newFromBuilder($attributes);
    }

    private function getGeneralSettings(): array
    {
        return Cache::remember('front.general_settings', 60, function () {
            $settings = GeneralSetting::all();
            $data = [];
            foreach ($settings as $s) {
                $data[$s->nama] = $s->status;
            }

            return $data;
        });
    }
}
