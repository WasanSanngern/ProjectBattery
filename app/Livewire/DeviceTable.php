<?php

namespace App\Livewire;

use App\Models\Device;
use Livewire\Component;
use Livewire\WithPagination;

class DeviceTable extends Component
{
    use WithPagination;

    public $showNotification = false;
    public $notificationDevice = null;

    protected $listeners = ['deviceCreated' => 'showDeviceNotification'];

    public function showDeviceNotification($device)
    {
        $this->notificationDevice = $device;
        $this->showNotification = true;
    }

    public function render()
    {
        return view('livewire.device-table', [
            'devices' => Device::orderByDesc('id')->paginate(10),
        ]);
    }
}
