<?php

namespace App\Http\Livewire\Admin\Datanilaiuts;

use Livewire\Component;

class Datanilaiuts extends Component
{
    public function render()
    {
        return view('livewire.admin.datanilaiuts.datanilaiuts')->extends('layouts.admin.app')
            ->section('content');
    }
}
