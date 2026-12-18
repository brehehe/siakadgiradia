<?php

namespace App\Http\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $username;
    public $password;

    protected $messages = [
        'username.required' => 'Harap isi Username Or Email !',
        'password.required' => 'Harap isi Password !',
    ];

    public function mount()
    {
        if (auth()->user()) {
            return redirect('/admin');
        }
    }

    public function render()
    {
        return view('livewire.auth.login')
            ->extends('layouts.admin.app')
            ->section('content');
    }

    public function login()
    {
        $this->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $fieldType = filter_var($this->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        if (Auth::attempt([$fieldType => $this->username, 'password' => $this->password])) {
            return redirect('/admin');
        } else {

            $this->dispatchBrowserEvent('alert', [
                'timer' => 3000, 'type' => 'error', 'message' => "Username Or Email atau Password Anda salah!"
            ]);
        }
    }
}
