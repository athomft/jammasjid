<?php

namespace App\Livewire;

use App\Models\Konten as KontenModel;
use App\Models\ReloadSetting;
use Livewire\Attributes\Authorize;
use Livewire\Component;

class KontenTengah extends Component
{
    public $data = [];

    #[Authorize('admin')]
    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->data = KontenModel::where('posisi', '1')->orderBy('id', 'asc')->get()->toArray();
    }

    public function toggleStatus($id)
    {
        $konten = KontenModel::findOrFail($id);
        $newStatus = $konten->status == '1' ? '0' : '1';
        $konten->update(['status' => $newStatus]);
        ReloadSetting::trigger();

        foreach ($this->data as &$item) {
            if ($item['id'] == $id) {
                $item['status'] = $newStatus;
                break;
            }
        }
    }

    public function render()
    {
        return view('livewire.konten-tengah', [
            'data' => $this->data,
        ]);
    }
}
