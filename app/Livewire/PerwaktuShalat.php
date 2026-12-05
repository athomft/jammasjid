<?php

namespace App\Livewire;

use App\Models\PerwaktuShalat as PerwaktuShalatModel;
use App\Models\ReloadSetting;
use App\Services\PrayerTimeService;
use Livewire\Attributes\Authorize;
use Livewire\Component;

class PerwaktuShalat extends Component
{
    public $data = [];

    public $editing = null;

    public $editField = null;

    public $editValue = '';

    #[Authorize('admin')]
    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->data = PerwaktuShalatModel::all()->toArray();
    }

    public function startEdit($id, $field, $value)
    {
        $this->editing = $id;
        $this->editField = $field;
        $this->editValue = (string) $value;
    }

    public function cancelEdit()
    {
        $this->editing = null;
        $this->editField = null;
        $this->editValue = '';
    }

    public function saveEdit($id, $field)
    {
        abort_unless(in_array($field, ['penyesuaian', 'jeda_iqomah', 'jeda_layar_mati'], true), 403);

        $this->validate([
            'editValue' => $field === 'penyesuaian'
                ? 'required|integer'
                : 'required|integer|min:0',
        ]);

        PerwaktuShalatModel::where('id', $id)->update([
            $field => $this->editValue,
        ]);

        app(PrayerTimeService::class)->clearCache();
        ReloadSetting::trigger();

        foreach ($this->data as &$item) {
            if ($item['id'] == $id) {
                $item[$field] = $this->editValue;
                break;
            }
        }

        $this->editing = null;
        $this->editField = null;
        $this->editValue = '';
    }

    public function render()
    {
        return view('livewire.perwaktu-shalat', [
            'data' => $this->data,
        ]);
    }
}
