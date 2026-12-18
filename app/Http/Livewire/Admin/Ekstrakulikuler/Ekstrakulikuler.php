<?php

namespace App\Http\Livewire\Admin\Ekstrakulikuler;

use Livewire\Component;

class Ekstrakulikuler extends Component
{
    public function render()
    {
        return view('livewire.admin.ekstrakulikuler.ekstrakulikuler')->extends('layouts.admin.app')
            ->section('content');
    }
}
