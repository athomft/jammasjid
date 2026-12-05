<?php

namespace App\Livewire;

use App\Models\JadwalImam as JadwalImamModel;
use App\Models\Petugas;
use App\Models\ReloadSetting;
use Livewire\Attributes\Authorize;
use Livewire\Component;

class JadwalImam extends Component
{
    public $data = [];

    public $petugasList = [];

    public $editing = null;

    public $editField = null;

    public $editValue = '';

    public $savedMessage = '';

    #[Authorize('admin')]
    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->data = JadwalImamModel::all()->keyBy('hari')->toArray();
        $this->petugasList = Petugas::orderBy('nama')->get()->toArray();
    }

    public function startEdit($hari, $field, $value)
    {
        $this->editing = $hari;
        $this->editField = $field;
        $this->editValue = (string) $value;
    }

    public function cancelEdit()
    {
        $this->editing = null;
        $this->editField = null;
        $this->editValue = '';
    }

    public function saveEdit($hari, $field)
    {
        $this->validate([
            'editValue' => 'nullable|integer',
        ]);

        JadwalImamModel::where('hari', $hari)->update([
            $field => $this->editValue ?: null,
        ]);

        ReloadSetting::trigger();

        $this->data[$hari][$field] = $this->editValue ?: null;
        $this->editing = null;
        $this->editField = null;
        $this->editValue = '';
        $this->savedMessage = ucfirst($field).' untuk '.$hari.' berhasil diupdate.';
        $this->dispatch('flash-message', message: $this->savedMessage);
    }

    public function render()
    {
        $waktus = ['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'];

        return view('livewire.jadwal-imam', [
            'data' => $this->data,
            'petugasList' => $this->petugasList,
            'waktus' => $waktus,
        ]);
    }
}
