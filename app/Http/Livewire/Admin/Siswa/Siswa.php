<?php

namespace App\Http\Livewire\Admin\Siswa;

use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class Siswa extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $siswa = 'siswa';

    public $NISN, $nama_lengkap, $email, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $agama, $alamat;

    protected $messages = [
        'NISN.required' => 'Isi Kolom NISN !',
        'nama_lengkap.required' => 'Isi Kolom Nama Lengkap !',
        'email.required' => 'Harap isi E-Mail !',
        'email.email' => 'Beri tanda @ | Contoh : admin@gmail.com',
        'tempat_lahir.required' => 'Isi Kolom Tempat Lahir !',
        'tanggal_lahir.required' => 'Isi Kolom Tanggal Lahir !',
        'jenis_kelamin.required' => 'Isi Kolom Jenis Kelamin !',
        'agama.required' => 'Isi Kolom Agama !',
        'alamat.required' => 'Isi Kolom Alamat !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Student::find($this->type);
            $this->NISN = $data['NISN'];
            $this->nama_lengkap = $data['nama_lengkap'];
            $this->email = $data['email'];
            $this->tempat_lahir = $data['tempat_lahir'];
            $this->tanggal_lahir = $data['tanggal_lahir'];
            $this->jenis_kelamin = $data['jenis_kelamin'];
            $this->agama = $data['agama'];
            $this->alamat = $data['alamat'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->NISN = '';
        $this->nama_lengkap = '';
        $this->email = '';
        $this->tempat_lahir = '';
        $this->tanggal_lahir = '';
        $this->jenis_kelamin = '';
        $this->agama = '';
        $this->alamat = '';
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
            'NISN' => 'required',
            'nama_lengkap' => 'required',
            'email' => 'required|email',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'agama' => 'required',
            'alamat' => 'required',
        ]);

        Student::create([
            'NISN' => $this->NISN,
            'nama_lengkap' => $this->nama_lengkap,
            'email' => $this->email,
            'tempat_lahir' => $this->tempat_lahir,
            'tanggal_lahir' => $this->tanggal_lahir,
            'jenis_kelamin' => $this->jenis_kelamin,
            'agama' => $this->agama,
            'alamat' => $this->alamat,
        ]);

        User::create([
            'name' => $this->nama_lengkap,
            'username' => $this->NISN,
            'email' => $this->email,
            'role' => 'siswa',
            'password' => Hash::make($this->NISN),
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Gedung Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'NISN' => 'required',
            'nama_lengkap' => 'required',
            'email' => 'required|email',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'agama' => 'required',
            'alamat' => 'required',
        ]);

        $update = Student::find($this->type);

        $update->NISN = $this->NISN;
        $update->nama_lengkap = $this->nama_lengkap;
        $update->email = $this->email;
        $update->tempat_lahir = $this->tempat_lahir;
        $update->tanggal_lahir = $this->tanggal_lahir;
        $update->jenis_kelamin = $this->jenis_kelamin;
        $update->agama = $this->agama;
        $update->alamat = $this->alamat;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Gedung Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Student::find($id);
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
            'livewire.admin.siswa.siswa',
            [
                'student' => Student::search($this->search)
                    ->orderBy('nama_lengkap', 'asc')
                    ->paginate($this->perPage)
            ]
        )->extends('layouts.admin.app')
            ->section('content');
    }
}
