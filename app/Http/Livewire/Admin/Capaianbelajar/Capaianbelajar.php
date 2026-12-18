<?php

namespace App\Http\Livewire\Admin\Capaianbelajar;

use Livewire\Component;

class Capaianbelajar extends Component
{
    public function render()
    {
        return view('livewire.admin.capaianbelajar.capaianbelajar')->extends('layouts.admin.app')
            ->section('content');
    }
}
