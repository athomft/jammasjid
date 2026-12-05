<?php

namespace App\Http\Controllers;

use App\Models\Konten;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KontenController extends Controller
{
    public function index(): View
    {
        $data = Konten::get();

        return view('admin.konten.index', compact('data'));
    }

    public function indexTengah(): View
    {
        return view('admin.konten-tengah.index');
    }

    public function indexRunningText(): View
    {
        return view('admin.running-text.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'posisi' => 'required|in:1,2',
            'arab' => 'nullable|string',
            'teks' => 'required_if:posisi,2|nullable|string',
            'quoted_by' => 'nullable|string|max:255',
            'masa_tayang' => 'nullable|in:0,1,2',
            'tgl_mulai' => 'nullable|date',
            'tgl_selesai' => 'nullable|date|after_or_equal:tgl_mulai',
            'durasi' => 'nullable|integer|min:1',
        ]);

        if ($validated['posisi'] == '1' && blank($validated['arab'] ?? null) && blank($validated['teks'] ?? null)) {
            return back()->withErrors(['arab' => 'Konten tengah memerlukan teks Arab atau teks terjemahan.'])->withInput();
        }

        Konten::create([
            'posisi' => $validated['posisi'],
            'arab' => $validated['arab'] ?? null,
            'teks' => $validated['teks'] ?? null,
            'quoted_by' => $validated['quoted_by'] ?? null,
            'masa_tayang' => $validated['masa_tayang'] ?? '0',
            'tgl_mulai' => $validated['tgl_mulai'] ?? null,
            'tgl_selesai' => $validated['tgl_selesai'] ?? null,
            'durasi' => $validated['durasi'] ?? null,
            'status' => $request->status ?? '1',
            'created_by' => auth()->id(),
        ]);

        $route = $request->posisi == '1' ? 'konten-tengah.index' : 'running-text.index';

        return redirect()->route($route)->with('success', 'Konten berhasil ditambahkan');
    }

    public function update(Request $request, Konten $konten): RedirectResponse
    {
        $validated = $request->validate([
            'posisi' => 'required|in:1,2',
            'arab' => 'nullable|string',
            'teks' => 'required_if:posisi,2|nullable|string',
            'quoted_by' => 'nullable|string|max:255',
            'masa_tayang' => 'nullable|in:0,1,2',
            'tgl_mulai' => 'nullable|date',
            'tgl_selesai' => 'nullable|date|after_or_equal:tgl_mulai',
            'durasi' => 'nullable|integer|min:1',
        ]);

        if ($validated['posisi'] == '1' && blank($validated['arab'] ?? null) && blank($validated['teks'] ?? null)) {
            return back()->withErrors(['arab' => 'Konten tengah memerlukan teks Arab atau teks terjemahan.'])->withInput();
        }

        $konten->update([
            'posisi' => $validated['posisi'],
            'arab' => $validated['arab'] ?? null,
            'teks' => $validated['teks'] ?? null,
            'quoted_by' => $validated['quoted_by'] ?? null,
            'masa_tayang' => $validated['masa_tayang'] ?? '0',
            'tgl_mulai' => $validated['tgl_mulai'] ?? null,
            'tgl_selesai' => $validated['tgl_selesai'] ?? null,
            'durasi' => $validated['durasi'] ?? null,
            'status' => $request->status ?? $konten->status,
            'updated_by' => auth()->id(),
        ]);

        $route = $request->posisi == '1' ? 'konten-tengah.index' : 'running-text.index';

        return redirect()->route($route)->with('success', 'Konten berhasil diupdate');
    }

    public function destroy(Konten $konten): RedirectResponse
    {
        $posisi = $konten->posisi;
        $konten->delete();
        $route = $posisi == '1' ? 'konten-tengah.index' : 'running-text.index';

        return redirect()->route($route)->with('success', 'Konten berhasil dihapus');
    }

    public function toggleStatus(Konten $konten): RedirectResponse
    {
        $konten->update([
            'status' => $konten->status == '1' ? '0' : '1',
        ]);

        return back()->with('success', 'Status berhasil diupdate');
    }
}
