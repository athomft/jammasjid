<?php

namespace App\Http\Controllers;

use App\Models\Masjid;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class MasjidController extends Controller
{
    public function index(): View
    {
        $masjid = Masjid::first();

        return view('admin.pengaturan.masjid', compact('masjid'));
    }

    public function update(Request $request): RedirectResponse
    {
        $masjid = Masjid::first();

        $request->validate([
            'nama' => 'required',
        ]);

        if (! $masjid) {
            return redirect()->route('pengaturan.masjid')->with('error', 'Data masjid tidak ditemukan');
        }

        $masjid->update([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'updated_by' => auth()->id(),
        ]);

        Cache::forget('front.masjid.v2');

        return redirect()->route('pengaturan.masjid')->with('success', 'Data masjid berhasil diupdate');
    }
}
