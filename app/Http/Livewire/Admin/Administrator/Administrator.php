<?php

namespace App\Http\Livewire\Admin\Administrator;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class Administrator extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $username, $password, $nama_lengkap, $email, $no_hp, $jabatan;

    protected $messages = [
        'username.required' => 'Isi Kolom Username !',
        'password.required' => 'Isi Kolom Password !',
        'nama_lengkap.required' => 'Isi Kolom Lantai !',
        'email.required' => 'Isi Kolom Email !',
        'email.email' => 'Beri tanda @ | Contoh : admin@gmail.com',
        'no_hp.required' => 'Isi Kolom No Telepon !',
        'jabatan.required' => 'Isi Kolom Jabatan !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Admin::find($this->type);
            $this->username = $data['username'];
            $this->password = $data['password'];
            $this->nama_lengkap = $data['nama_lengkap'];
            $this->email = $data['email'];
            $this->no_hp = $data['no_hp'];
            $this->jabatan = $data['jabatan'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->username = '';
        $this->password = '';
        $this->nama_lengkap = '';
        $this->email = '';
        $this->no_hp = '';
        $this->jabatan = '';
    }

    public function close()
    {
        $this->resetInputFields();
    }

    public function type($get)
    {
        $this->type = $get;
    }

    public function store()
    {
        $this->validate([
            'username' => 'required',
            'password' => 'required',
            'nama_lengkap' => 'required',
            'email' => 'required|email',
            'no_hp' => 'required',
            'jabatan' => 'required',
        ]);

        Admin::create([
            'username' => $this->username,
            'password' => $this->password,
            'nama_lengkap' => $this->nama_lengkap,
            'email' => $this->email,
            'no_hp' => $this->no_hp,
            'jabatan' => $this->jabatan,
        ]);

        User::create([
            'name' => $this->nama_lengkap,
            'username' => $this->username,
            'email' => $this->email,
            'role' => 'admin',
            'password' => Hash::make($this->password)
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Gedung Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'username' => 'required',
            'nama_lengkap' => 'required',
            'email' => 'required|email',
            'no_hp' => 'required',
            'jabatan' => 'required',
        ]);

        $update = Admin::find($this->type);

        $update->username = $this->username;
        $update->nama_lengkap = $this->nama_lengkap;
        $update->email = $this->email;
        $update->no_hp = $this->no_hp;
        $update->jabatan = $this->jabatan;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Gedung Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Admin::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'error', 'message' => "Gedung Telah Dihapus !"]);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view(
            'livewire.admin.administrator.administrator',
            [
                'admin' => Admin::search($this->search)
                    ->orderBy('nama_lengkap', 'asc')
                    ->paginate($this->perPage)
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
