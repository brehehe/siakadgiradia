<?php

namespace App\Http\Livewire\Admin\Absensiswa;

use Livewire\Component;

class Absensiswa extends Component
{
    public function render()
    {
        return view('livewire.admin.absensiswa.absensiswa')->extends('layouts.admin.app')
            ->section('content');
    }
}
