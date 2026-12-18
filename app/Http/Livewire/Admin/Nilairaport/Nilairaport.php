<?php

namespace App\Http\Livewire\Admin\Nilairaport;

use Livewire\Component;

class Nilairaport extends Component
{
    public function render()
    {
        return view('livewire.admin.nilairaport.nilairaport')->extends('layouts.admin.app')
            ->section('content');
    }
}
