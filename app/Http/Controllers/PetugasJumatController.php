<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use App\Models\PetugasJumat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PetugasJumatController extends Controller
{
    public function index(): View
    {
        $data = PetugasJumat::get();
        $petugas = Petugas::orderBy('nama')->get();

        return view('admin.petugas_jumat.index', compact('data', 'petugas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'tanggal' => 'required',
            'khatib' => 'required|exists:petugas,id',
            'imam' => 'required|exists:petugas,id',
            'muadzin_1' => 'required|exists:petugas,id',
        ]);

        $exists = PetugasJumat::withTrashed()->where('tanggal', $request->tanggal)->exists();
        if ($exists) {
            return back()->withInput()->with('error', 'Petugas untuk tanggal ini sudah ada');
        }

        PetugasJumat::create([
            'tanggal' => $request->tanggal,
            'khatib' => $request->khatib,
            'imam' => $request->imam,
            'muadzin_1' => $request->muadzin_1,
            'muadzin_2' => $request->muadzin_2,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('petugas-jumat.index')->with('success', 'Petugas berhasil ditambahkan');
    }

    public function update(Request $request, PetugasJumat $petugasJumat): RedirectResponse
    {
        $request->validate([
            'tanggal' => 'required',
            'khatib' => 'required|exists:petugas,id',
            'imam' => 'required|exists:petugas,id',
            'muadzin_1' => 'required|exists:petugas,id',
        ]);

        $exists = PetugasJumat::withTrashed()->where('tanggal', $request->tanggal)
            ->where('id', '!=', $petugasJumat->id)
            ->exists();
        if ($exists) {
            return back()->withInput()->with('error', 'Petugas untuk tanggal ini sudah ada');
        }

        $petugasJumat->update([
            'tanggal' => $request->tanggal,
            'khatib' => $request->khatib,
            'imam' => $request->imam,
            'muadzin_1' => $request->muadzin_1,
            'muadzin_2' => $request->muadzin_2,
        ]);

        return redirect()->route('petugas-jumat.index')->with('success', 'Petugas berhasil diupdate');
    }

    public function destroy(PetugasJumat $petugasJumat): RedirectResponse
    {
        $petugasJumat->delete();

        return redirect()->route('petugas-jumat.index')->with('success', 'Petugas berhasil dihapus');
    }
}
