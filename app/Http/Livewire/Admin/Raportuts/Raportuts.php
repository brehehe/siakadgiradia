<?php

namespace App\Http\Livewire\Admin\Raportuts;

use Livewire\Component;

class Raportuts extends Component
{
    public function render()
    {
        return view('livewire.admin.raportuts.raportuts')->extends('layouts.admin.app')
        ->section('content');
    }
}
