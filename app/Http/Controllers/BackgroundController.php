<?php

namespace App\Http\Controllers;

use App\Models\Background;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BackgroundController extends Controller
{
    public function index($tipe = 'picture'): View
    {
        $data = Background::get();

        return view('admin.pengaturan.background', compact('data', 'tipe'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,gif,mp4,webm|max:51200',
        ]);

        $file = $request->file('file');
        $filename = Str::random(20).'.'.$file->extension();
        $tipe = Str::contains($file->getMimeType(), 'video') ? 'video' : 'picture';

        $dir = $tipe === 'video' ? 'uploads/videos' : 'uploads/images';
        $file->move(public_path($dir), $filename);

        Background::create([
            'tipe' => $tipe,
            'file' => $filename,
            'created_by' => auth()->id(),
            'status' => '1',
        ]);

        return redirect()->route('pengaturan.background', $tipe)->with('success', 'Background berhasil ditambahkan');
    }

    public function destroy(Background $background): RedirectResponse
    {
        $tipe = $background->tipe;
        $dir = $background->tipe === 'video' ? 'uploads/videos' : 'uploads/images';
        $path = public_path($dir.'/'.$background->file);
        if (file_exists($path)) {
            unlink($path);
        }
        $background->delete();

        return redirect()->route('pengaturan.background', $tipe)->with('success', 'Background berhasil dihapus');
    }

    public function toggleStatus(Background $background): RedirectResponse
    {
        $background->update([
            'status' => $background->status == '1' ? '0' : '1',
        ]);

        return redirect()->route('pengaturan.background', $background->tipe)->with('success', 'Status background berhasil diupdate');
    }
}
