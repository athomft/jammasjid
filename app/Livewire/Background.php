<?php

namespace App\Livewire;

use App\Models\Background as BackgroundModel;
use App\Models\ReloadSetting;
use Livewire\Attributes\Authorize;
use Livewire\Component;

class Background extends Component
{
    public $backgrounds = [];

    public $tipe = 'picture';

    #[Authorize('admin')]
    public function mount($tipe = 'picture')
    {
        $this->tipe = in_array($tipe, ['picture', 'video']) ? $tipe : 'picture';
        $this->loadData();
    }

    public function setTipe($tipe)
    {
        $this->tipe = in_array($tipe, ['picture', 'video']) ? $tipe : 'picture';
        return $this->redirect(route('pengaturan.background', $this->tipe));
    }

    public function loadData()
    {
        $this->backgrounds = BackgroundModel::orderBy('id', 'desc')->get()->toArray();
    }

    public function toggleStatus($id)
    {
        $bg = BackgroundModel::find($id);
        if ($bg) {
            $newStatus = $bg->status == '1' ? '0' : '1';
            $bg->update(['status' => $newStatus]);
            ReloadSetting::trigger();
            $this->loadData();
            session()->flash('success', 'Status background berhasil diubah');
        }

        return $this->redirect(route('pengaturan.background', $this->tipe));
    }

    public function deactivateAll()
    {
        BackgroundModel::where('tipe', $this->tipe)->update(['status' => '0']);
        ReloadSetting::trigger();
        $this->loadData();
        session()->flash('success', 'Semua background '.($this->tipe == 'picture' ? 'gambar' : 'video').' berhasil dinonaktifkan');

        return $this->redirect(route('pengaturan.background', $this->tipe));
    }

    public function activateAll()
    {
        BackgroundModel::where('tipe', $this->tipe)->update(['status' => '1']);
        ReloadSetting::trigger();
        $this->loadData();
        session()->flash('success', 'Semua background '.($this->tipe == 'picture' ? 'gambar' : 'video').' berhasil diaktifkan');

        return $this->redirect(route('pengaturan.background', $this->tipe));
    }

    public function render()
    {
        $filtered = collect($this->backgrounds)->filter(fn ($b) => $b['tipe'] === $this->tipe)->values()->toArray();

        return view('livewire.background', [
            'data' => $filtered,
            'tipe' => $this->tipe,
        ]);
    }
}
