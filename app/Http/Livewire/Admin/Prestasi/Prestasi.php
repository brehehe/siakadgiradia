<?php

namespace App\Http\Livewire\Admin\Prestasi;

use Livewire\Component;

class Prestasi extends Component
{
    public function render()
    {
        return view('livewire.admin.prestasi.prestasi')->extends('layouts.admin.app')
            ->section('content');
    }
}
