<?php

namespace App\Http\Controllers;

use App\Models\GeneralSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class GeneralController extends Controller
{
    public function index(): View
    {
        $data = GeneralSetting::all();

        return view('admin.pengaturan.general', compact('data'));
    }

    public function toggleStatus(GeneralSetting $generalSetting): RedirectResponse
    {
        $generalSetting->update([
            'status' => $generalSetting->status == '1' ? '0' : '1',
        ]);
        Cache::forget('front.general_settings');

        return back()->with('success', 'Status berhasil diupdate');
    }
}
