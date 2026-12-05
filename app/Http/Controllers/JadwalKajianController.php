<?php

namespace App\Http\Controllers;

use App\Models\JadwalKajian;
use App\Models\Petugas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalKajianController extends Controller
{
    public function index(): View
    {
        $data = JadwalKajian::orderBy('tanggal', 'asc')->get();
        $petugas = Petugas::all();
        return view('admin.jadwal_kajian.index', compact('data', 'petugas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $isCustom = $request->petugas_id === 'custom' || $request->petugas_type === 'custom';

        if ($isCustom) {
            $request->validate([
                'ustadz_custom' => 'required',
                'materi' => 'required',
                'waktu' => 'required',
            ]);
            $petugasId = null;
            $ustadzCustom = $request->ustadz_custom;
        } else {
            $request->validate([
                'petugas_id' => 'required',
                'materi' => 'required',
                'waktu' => 'required',
            ]);
            $petugasId = $request->petugas_id;
            $ustadzCustom = null;
        }

        JadwalKajian::create([
            'petugas_id' => $petugasId,
            'ustadz_custom' => $ustadzCustom,
            'materi' => $request->materi,
            'tanggal' => $request->tanggal,
            'waktu' => $request->waktu,
        ]);

        return redirect()->route('jadwal-kajian.index')->with('success', 'Jadwal kajian berhasil ditambahkan');
    }

    public function update(Request $request, JadwalKajian $jadwalKajian): RedirectResponse
    {
        $isCustom = $request->petugas_id === 'custom' || $request->petugas_type === 'custom';

        if ($isCustom) {
            $request->validate([
                'ustadz_custom' => 'required',
                'materi' => 'required',
                'waktu' => 'required',
            ]);
            $petugasId = null;
            $ustadzCustom = $request->ustadz_custom;
        } else {
            $request->validate([
                'petugas_id' => 'required',
                'materi' => 'required',
                'waktu' => 'required',
            ]);
            $petugasId = $request->petugas_id;
            $ustadzCustom = null;
        }

        $jadwalKajian->update([
            'petugas_id' => $petugasId,
            'ustadz_custom' => $ustadzCustom,
            'materi' => $request->materi,
            'tanggal' => $request->tanggal,
            'waktu' => $request->waktu,
        ]);

        return redirect()->route('jadwal-kajian.index')->with('success', 'Jadwal kajian berhasil diupdate');
    }

    public function destroy(JadwalKajian $jadwalKajian): RedirectResponse
    {
        $jadwalKajian->delete();
        return redirect()->route('jadwal-kajian.index')->with('success', 'Jadwal kajian berhasil dihapus');
    }
}
