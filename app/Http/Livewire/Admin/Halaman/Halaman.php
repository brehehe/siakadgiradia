<?php

namespace App\Http\Livewire\Admin\Halaman;

use Livewire\Component;

class Halaman extends Component
{
    public function render()
    {
        return view('livewire.admin.halaman.halaman')->extends('layouts.admin.app')
            ->section('content');
    }
}
