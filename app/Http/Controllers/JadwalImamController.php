<?php

namespace App\Http\Controllers;

use App\Models\JadwalImam;
use App\Models\Petugas;
use Illuminate\View\View;

class JadwalImamController extends Controller
{
    public function index(): View
    {
        $data = JadwalImam::all();
        $petugas = Petugas::orderBy('nama')->get();
        return view('admin.jadwal_imam.index', compact('data', 'petugas'));
    }
}
