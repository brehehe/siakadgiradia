<?php

namespace App\Http\Livewire\Main\Main;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.main.main.index')
        ->extends('layouts.main.app')
        ->section('content');
    }
}
