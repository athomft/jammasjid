<?php

namespace App\Http\Controllers;

use App\Models\Background;
use App\Models\GeneralSetting;
use App\Models\JadwalKajian;
use App\Models\Konten;
use App\Models\PerwaktuShalat;
use App\Models\ReloadSetting;
use App\Services\HijriDateService;
use App\Support\Hari;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FrontApiController extends Controller
{
    public function reload(Request $request): JsonResponse
    {
        $this->requireDisplaySecret($request);

        $reload = ReloadSetting::first();
        $status = ($reload && $reload->status == '1');

        return response()->json(['status' => $status]);
    }

    public function resetReload(Request $request): JsonResponse
    {
        $this->requireDisplaySecret($request);

        ReloadSetting::query()->update(['status' => '0']);

        return response()->json(['status' => true]);
    }

    private function requireDisplaySecret(Request $request): void
    {
        $secret = config('display.api_secret');

        if ($secret === '' || $secret === null) {
            return;
        }

        abort_unless(hash_equals($secret, (string) $request->header('X-Display-Secret', '')), 403);
    }

    public function getBackground(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tipe' => 'required|in:picture,video',
        ]);

        $typeDir = ($validated['tipe'] === 'picture') ? 'images' : 'videos';

        $backgrounds = Background::where('tipe', $validated['tipe'])
            ->where('status', '1')
            ->get();

        $data = [];
        foreach ($backgrounds as $bg) {
            $data[] = asset("uploads/{$typeDir}/{$bg->file}");
        }
        shuffle($data);

        return response()->json($data);
    }

    public function getJadwalImam(Request $request): JsonResponse
    {
        $today = Hari::canonicalize($request->input('today', Hari::key(Carbon::now())));
        $tomorrow = Hari::canonicalize($request->input('tomorrow', Hari::key(Carbon::now()->addDay())));

        $getToday = DB::table('jadwal_imam')
            ->leftJoin('petugas as u0', 'jadwal_imam.subuh', '=', 'u0.id')
            ->leftJoin('petugas as u1', 'jadwal_imam.dzuhur', '=', 'u1.id')
            ->leftJoin('petugas as u2', 'jadwal_imam.ashar', '=', 'u2.id')
            ->leftJoin('petugas as u3', 'jadwal_imam.maghrib', '=', 'u3.id')
            ->leftJoin('petugas as u4', 'jadwal_imam.isya', '=', 'u4.id')
            ->where('jadwal_imam.hari', $today)
            ->select(
                'u0.nama as user_subuh', 'u1.nama as user_dzuhur',
                'u2.nama as user_ashar', 'u3.nama as user_maghrib', 'u4.nama as user_isya'
            )
            ->first();

        $getTomorrow = DB::table('jadwal_imam')
            ->leftJoin('petugas as u0', 'jadwal_imam.subuh', '=', 'u0.id')
            ->leftJoin('petugas as u1', 'jadwal_imam.dzuhur', '=', 'u1.id')
            ->leftJoin('petugas as u2', 'jadwal_imam.ashar', '=', 'u2.id')
            ->leftJoin('petugas as u3', 'jadwal_imam.maghrib', '=', 'u3.id')
            ->leftJoin('petugas as u4', 'jadwal_imam.isya', '=', 'u4.id')
            ->where('jadwal_imam.hari', $tomorrow)
            ->select(
                'u0.nama as user_subuh', 'u1.nama as user_dzuhur',
                'u2.nama as user_ashar', 'u3.nama as user_maghrib', 'u4.nama as user_isya'
            )
            ->first();

        $data = [
            'today' => [
                'subuh' => $getToday->user_subuh ?? null,
                'dzuhur' => $getToday->user_dzuhur ?? null,
                'ashar' => $getToday->user_ashar ?? null,
                'maghrib' => $getToday->user_maghrib ?? null,
                'isya' => $getToday->user_isya ?? null,
            ],
            'tomorrow' => [
                'subuh' => $getTomorrow->user_subuh ?? null,
                'dzuhur' => $getTomorrow->user_dzuhur ?? null,
                'ashar' => $getTomorrow->user_ashar ?? null,
                'maghrib' => $getTomorrow->user_maghrib ?? null,
                'isya' => $getTomorrow->user_isya ?? null,
            ],
        ];

        return response()->json($data);
    }

    public function getPetugasJumat(Request $request): JsonResponse
    {
        $hari = Hari::canonicalize($request->input('hari', Hari::key(Carbon::now())));
        $today = Carbon::now();

        $offsets = [
            'rabu' => 2, 'kamis' => 1, 'jumat' => 0,
            'sabtu' => 6, 'minggu' => 5, 'senin' => 4, 'selasa' => 3,
        ];
        $tsLabels = [
            'senin' => '4 Hari Lagi', 'selasa' => '3 Hari Lagi',
            'rabu' => '2 Hari Lagi', 'kamis' => '1 Hari Lagi',
            'jumat' => 'Hari Ini', 'sabtu' => '6 Hari Lagi',
            'minggu' => '5 Hari Lagi',
        ];
        $tsSecLabels = [
            'senin' => '10 Hari Lagi', 'selasa' => '10 Hari Lagi',
            'rabu' => '9 Hari Lagi', 'kamis' => '8 Hari Lagi',
            'jumat' => 'Jumat Depan', 'sabtu' => '13 Hari Lagi',
            'minggu' => '12 Hari Lagi',
        ];

        $offset = $offsets[$hari] ?? 0;
        $tf = $today->copy()->addDays($offset)->format('Y-m-d');
        $tf_next = $today->copy()->addDays($offset + 7)->format('Y-m-d');
        $ts = $tsLabels[$hari] ?? $tf;
        $ts_sec = $tsSecLabels[$hari] ?? $tf_next;

        $petugas1 = $this->getPetugasForDate($tf, $ts, $tf);
        $petugas2 = $this->getPetugasForDate($tf_next, $ts_sec, $tf_next);

        return response()->json(['petugas1' => $petugas1, 'petugas2' => $petugas2]);
    }

    private function getPetugasForDate($tanggal, $label, $dateStr): array
    {
        $petugas = DB::table('petugas_jumat')
            ->leftJoin('petugas as u0', 'petugas_jumat.muadzin_1', '=', 'u0.id')
            ->leftJoin('petugas as u1', 'petugas_jumat.muadzin_2', '=', 'u1.id')
            ->leftJoin('petugas as u2', 'petugas_jumat.khatib', '=', 'u2.id')
            ->leftJoin('petugas as u3', 'petugas_jumat.imam', '=', 'u3.id')
            ->where('petugas_jumat.tanggal', $tanggal)
            ->whereNull('petugas_jumat.deleted_at')
            ->select(
                'u0.nama as muadzin_1', 'u1.nama as muadzin_2',
                'u2.nama as khatib', 'u3.nama as imam'
            )
            ->first();

        return [
            'ts' => $label,
            'tf' => $dateStr,
            'muadzin_1' => $petugas->muadzin_1 ?? null,
            'muadzin_2' => $petugas->muadzin_2 ?? null,
            'khatib' => $petugas->khatib ?? null,
            'imam' => $petugas->imam ?? null,
        ];
    }

    public function getHijri(Request $request, HijriDateService $hijri): JsonResponse
    {
        $hijriSetting = PerwaktuShalat::where('nama', 'Hijriah')->first();
        $penyesuaian = $hijriSetting ? $hijriSetting->penyesuaian : 0;

        $date = Carbon::now()->addDays((int) $penyesuaian);
        $maghrib = $request->input('maghrib', Carbon::now()->format('Y-m-d').' 18:00:00');

        $selisih = Carbon::parse(Carbon::now()->format('Y-m-d').' 23:59:59')
            ->diff(Carbon::parse($maghrib));

        $pergantianHari = $date->copy()
            ->addHours((int) $selisih->h)
            ->addMinutes((int) $selisih->i)
            ->addSeconds((int) $selisih->s);

        return response()->json(['hijri' => $hijri->toHijriDateString($pergantianHari)]);
    }

    public function getGeneral(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
        ]);

        $setting = GeneralSetting::where('nama', $validated['nama'])->first();

        return response()->json(['status' => $setting ? (string) $setting->status : '0']);
    }

    public function getKajian(): JsonResponse
    {
        $today = now()->toDateString();
        $kajianList = JadwalKajian::with('petugas')
            ->where(function ($query) use ($today) {
                $query->whereDate('tanggal', '>=', $today)
                    ->orWhereNull('tanggal');
            })
            ->orderByRaw('tanggal IS NULL, tanggal ASC')
            ->orderByDesc('id')
            ->get();

        if ($kajianList->isEmpty()) {
            return response()->json(['html' => '']);
        }

        $kajianSlides = $kajianList->map(function ($item) {
            return [
                'ustadz' => $item->ustadz_custom ?: ($item->petugas ? $item->petugas->nama : null),
                'materi' => $item->materi,
                'tanggal' => $item->tanggal ? $this->dateIndo($item->tanggal) : null,
                'waktu' => $item->waktu,
            ];
        });

        return response()->json([
            'html' => view('front.partials.kajian', compact('kajianSlides'))->render(),
        ]);
    }

    private function dateIndo($date): string
    {
        $d = Carbon::parse($date);
        $bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        return $d->day.' '.$bulan[$d->month - 1].' '.$d->year;
    }

    public function getRunningText(): JsonResponse
    {
        $konten = Konten::where('posisi', '2')
            ->where('status', '1')
            ->orderByDesc('id')
            ->get();

        if ($konten->isEmpty()) {
            return response()->json(['status' => false, 'data' => '']);
        }

        $teks = [];
        foreach ($konten as $k) {
            $teks[] = '<div>'.e($k->teks).'</div>';
            $teks[] = '<img src="'.asset('uploads/icons/octagonal.svg').'" class="w-5 h-5 md:w-8 lg:h-8" alt="">';
        }

        return response()->json([
            'status' => true,
            'data' => implode(' ', $teks),
        ]);
    }

    public function getKontenTengah(): JsonResponse
    {
        $hariInggris = Carbon::now()->format('l');

        $konten = Konten::where('posisi', '1')
            ->where('status', '1')
            ->get()
            ->filter(function ($k) use ($hariInggris) {
                if ($k->masa_tayang == '0') {
                    return true;
                }
                if ($k->masa_tayang == '1') {
                    return in_array($hariInggris, ['Monday', 'Tuesday', 'Wednesday', 'Thursday']);
                }
                if ($k->masa_tayang == '2') {
                    return in_array($hariInggris, ['Friday', 'Saturday', 'Sunday']);
                }

                return false;
            })
            ->filter(function ($k) {
                if (! $k->tgl_mulai && ! $k->tgl_selesai) {
                    return true;
                }
                $now = Carbon::now();
                if ($k->tgl_mulai && $now->lt(Carbon::parse($k->tgl_mulai))) {
                    return false;
                }
                if ($k->tgl_selesai && $now->gt(Carbon::parse($k->tgl_selesai)->endOfDay())) {
                    return false;
                }

                return true;
            })
            ->map(function ($k) {
                return [
                    'arab' => e($k->arab),
                    'teks' => e($k->teks),
                    'quoted_by' => e($k->quoted_by),
                    'durasi' => $k->durasi,
                ];
            })
            ->values();

        return response()->json($konten);
    }
}
