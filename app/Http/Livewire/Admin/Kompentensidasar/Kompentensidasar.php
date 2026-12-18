<?php

namespace App\Http\Livewire\Admin\Kompentensidasar;

use Livewire\Component;

class Kompentensidasar extends Component
{
    public function render()
    {
        return view('livewire.admin.kompentensidasar.kompentensidasar')->extends('layouts.admin.app')
            ->section('content');
    }
}
