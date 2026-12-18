<?php

namespace App\Http\Livewire\Admin\Cetakraportuts;

use Livewire\Component;

class Cetakraportuts extends Component
{
    public function render()
    {
        return view('livewire.admin.cetakraportuts.cetakraportuts')->extends('layouts.admin.app')
            ->section('content');
    }
}
