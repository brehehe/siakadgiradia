<?php

namespace App\Http\Livewire\Admin\Guru;

use App\Models\Staffing;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class Guru extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $NIP, $nama_lengkap, $email, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $nikah, $lulusan, $agama, $alamat, $staffing_id;

    protected $messages = [
        'NIP.required' => 'Isi Kolom NIP !',
        'nama_lengkap.required' => 'Isi Kolom Nama Lengkap !',
        'email.required' => 'Harap isi E-Mail !',
        'email.email' => 'Beri tanda @ | Contoh : admin@gmail.com',
        'tempat_lahir.required' => 'Isi Kolom Tempat Lahir !',
        'tanggal_lahir.required' => 'Isi Kolom Tanggal Lahir !',
        'jenis_kelamin.required' => 'Isi Kolom Jenis Kelamin !',
        'nikah.required' => 'Isi Kolom Status Nikah !',
        'lulusan.required' => 'Isi Kolom Lulusan/Jurusan !',
        'agama.required' => 'Isi Kolom Agama !',
        'alamat.required' => 'Isi Kolom Alamat !',
        'staffing_id.required' => 'Isi Kolom Status Kepegawaian !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Teacher::find($this->type);
            $this->NIP = $data['NIP'];
            $this->nama_lengkap = $data['nama_lengkap'];
            $this->email = $data['email'];
            $this->tempat_lahir = $data['tempat_lahir'];
            $this->tanggal_lahir = $data['tanggal_lahir'];
            $this->jenis_kelamin = $data['jenis_kelamin'];
            $this->nikah = $data['nikah'];
            $this->lulusan = $data['lulusan'];
            $this->agama = $data['agama'];
            $this->alamat = $data['alamat'];
            $this->staffing_id = $data['staffing_id'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->NIP = '';
        $this->nama_lengkap = '';
        $this->email = '';
        $this->tempat_lahir = '';
        $this->tanggal_lahir = '';
        $this->jenis_kelamin = '';
        $this->nikah = '';
        $this->lulusan = '';
        $this->agama = '';
        $this->alamat = '';
        $this->staffing_id = '';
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
            'NIP' => 'required',
            'nama_lengkap' => 'required',
            'email' => 'required|email',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'nikah' => 'required',
            'lulusan' => 'required',
            'agama' => 'required',
            'alamat' => 'required',
            'staffing_id' => 'required',
        ]);

        Teacher::create([
            'NIP' => $this->NIP,
            'nama_lengkap' => $this->nama_lengkap,
            'email' => $this->email,
            'tempat_lahir' => $this->tempat_lahir,
            'tanggal_lahir' => $this->tanggal_lahir,
            'jenis_kelamin' => $this->jenis_kelamin,
            'nikah' => $this->nikah,
            'lulusan' => $this->lulusan,
            'agama' => $this->agama,
            'alamat' => $this->alamat,
            'staffing_id' => $this->staffing_id,
        ]);

        User::create([
            'name' => $this->nama_lengkap,
            'username' => $this->NIP,
            'email' => $this->email,
            'role' => 'guru',
            'password' => Hash::make($this->NIP),
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Gedung Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'NIP' => 'required',
            'nama_lengkap' => 'required',
            'email' => 'required|email',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'nikah' => 'required',
            'lulusan' => 'required',
            'agama' => 'required',
            'alamat' => 'required',
            'staffing_id' => 'required',
        ]);

        $update = Teacher::find($this->type);

        $update->NIP = $this->NIP;
        $update->nama_lengkap = $this->nama_lengkap;
        $update->email = $this->email;
        $update->tempat_lahir = $this->tempat_lahir;
        $update->tanggal_lahir = $this->tanggal_lahir;
        $update->jenis_kelamin = $this->jenis_kelamin;
        $update->nikah = $this->nikah;
        $update->lulusan = $this->lulusan;
        $update->agama = $this->agama;
        $update->alamat = $this->alamat;
        $update->staffing_id = $this->staffing_id;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Gedung Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Teacher::find($id);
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
            'livewire.admin.guru.guru',
            [
                'staffing' => Staffing::all(),
                'teacher' => Teacher::search($this->search)
                    ->orderBy('nama_lengkap', 'asc')
                    ->paginate($this->perPage)
            ]
        )->extends('layouts.admin.app')
            ->section('content');
    }
}
