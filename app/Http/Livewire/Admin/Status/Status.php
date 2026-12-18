<?php

namespace App\Http\Livewire\Admin\Status;

use Livewire\Component;

class Status extends Component
{
    public function render()
    {
        return view('livewire.admin.status.status')->extends('layouts.admin.app')
            ->section('content');
    }
}
