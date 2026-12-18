<?php

namespace App\Http\Livewire\Admin\Quiz;

use Livewire\Component;

class Quiz extends Component
{
    public function render()
    {
        return view('livewire.admin.quiz.quiz')->extends('layouts.admin.app')
            ->section('content');
    }
}
