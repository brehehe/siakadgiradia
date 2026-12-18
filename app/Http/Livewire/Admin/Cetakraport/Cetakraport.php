<?php

namespace App\Http\Livewire\Admin\Cetakraport;

use Livewire\Component;

class Cetakraport extends Component
{
    public function render()
    {
        return view('livewire.admin.cetakraport.cetakraport')->extends('layouts.admin.app')
            ->section('content');
    }
}
