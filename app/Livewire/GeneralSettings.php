<?php

namespace App\Livewire;

use App\Models\GeneralSetting;
use App\Models\ReloadSetting;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Authorize;
use Livewire\Component;

class GeneralSettings extends Component
{
    public $data = [];

    #[Authorize('admin')]
    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->data = GeneralSetting::all()->toArray();
    }

    public function toggleStatus($id)
    {
        $setting = GeneralSetting::findOrFail($id);
        $newStatus = $setting->status == '1' ? '0' : '1';
        $setting->update(['status' => $newStatus]);
        Cache::forget('front.general_settings');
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
        return view('livewire.general-settings', [
            'data' => $this->data,
        ]);
    }
}
