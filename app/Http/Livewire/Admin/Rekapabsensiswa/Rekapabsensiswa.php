<?php

namespace App\Http\Livewire\Admin\Rekapabsensiswa;

use Livewire\Component;

class Rekapabsensiswa extends Component
{
    public function render()
    {
        return view('livewire.admin.rekapabsensiswa.rekapabsensiswa')->extends('layouts.admin.app')
            ->section('content');
    }
}
