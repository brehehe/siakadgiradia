<?php

namespace App\Http\Livewire\Admin\Kepsek;

use App\Models\Headmaster;
use App\Models\Staffing;
use App\Models\User;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use File;
use Illuminate\Support\Facades\Hash;

class Kepsek extends Component
{
    use WithPagination, WithFileUploads;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $gambar, $NIP, $email, $nama_lengkap, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $no_hp, $NIK, $nikah, $lulusan, $agama, $alamat, $staffing_id;

    public $edit;

    protected $messages = [
        'gambar.required' => 'Gambar Harus diupload',
        'gambar.max' => 'Max Upload Gambar 10mb',
        'NIP.required' => 'Isi Kolom NIP !',
        'email.required' => 'Isi Kolom Email !',
        'email.email' => 'Beri tanda @ | Contoh : admin@gmail.com',
        'nama_lengkap.required' => 'Isi Kolom Nama Lengkap !',
        'tempat_lahir.required' => 'Isi Kolom Tempat Lahir !',
        'tanggal_lahir.required' => 'Isi Kolom Tanggal Lahir !',
        'jenis_kelamin.required' => 'Isi Kolom Jenis Kelamin !',
        'no_hp.required' => 'Isi Kolom Nomor Hp !',
        'NIK.required' => 'Isi Kolom NIK !',
        'nikah.required' => 'Isi Kolom Nikah !',
        'lulusan.required' => 'Isi Kolom Lulusan !',
        'agama.required' => 'Isi Kolom Agama !',
        'alamat.required' => 'Isi Kolom Alamat !',
        'staffing_id.required' => 'Isi Kolom Status Kepegawaian !',
    ];

    public function edit()
    {
        if (empty($this->edit)) {

            $this->edit = '1';
            $this->gambar = '';

        } elseif ($this->edit == '1') {

            $this->edit = '';
            $school = Headmaster::find(1);
            $this->gambar = $school['gambar'];
        }
    }

    public function mount()
    {
        $school = Headmaster::find(1);
        $this->gambar = $school['gambar'];
        $this->NIP = $school['NIP'];
        $this->email = $school['email'];
        $this->nama_lengkap = $school['nama_lengkap'];
        $this->tempat_lahir = $school['tempat_lahir'];
        $this->tanggal_lahir = $school['tanggal_lahir'];
        $this->jenis_kelamin = $school['jenis_kelamin'];
        $this->no_hp = $school['no_hp'];
        $this->NIK = $school['NIK'];
        $this->nikah = $school['nikah'];
        $this->lulusan = $school['lulusan'];
        $this->agama = $school['agama'];
        $this->alamat = $school['alamat'];
        $this->staffing_id = $school['staffing_id'];
    }

    public function update()
    {
        $this->validate([
            'gambar' => 'max:10240',
            'NIP' => 'required',
            'email' => 'required|email',
            'nama_lengkap' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'no_hp' => 'required',
            'NIK' => 'required',
            'nikah' => 'required',
            'lulusan' => 'required',
            'agama' => 'required',
            'alamat' => 'required',
            'staffing_id' => 'required',
        ]);

        $update = Headmaster::find(1);

        if($this->gambar){
            File::delete(public_path('storage/'.$update->gambar));
            $filepath1 = $this->gambar->store('upload');
            $update->gambar = $filepath1;
        }

        $update->NIP = $this->NIP;
        $update->email = $this->email;
        $update->nama_lengkap = $this->nama_lengkap;
        $update->tempat_lahir = $this->tempat_lahir;
        $update->tanggal_lahir = $this->tanggal_lahir;
        $update->jenis_kelamin = $this->jenis_kelamin;
        $update->no_hp = $this->no_hp;
        $update->NIK = $this->NIK;
        $update->nikah = $this->nikah;
        $update->lulusan = $this->lulusan;
        $update->agama = $this->agama;
        $update->alamat = $this->alamat;
        $update->staffing_id = $this->staffing_id;

        $update->save();

        $update_user = User::find(2);
        $update_user->name = $this->nama_lengkap;
        $update_user->NIP = $this->NIP;
        $update_user->email = $this->email;
        $update_user->role = 'kepala_sekolah';
        $update_user->password = Hash::make($this->NIP);

        session()->flash('message', 'Data Kepala Sekolah Berhasil Di update.');

        $this->edit();
        $this->emit('Popup');
        return redirect()->to('/admin/kepsek');
    }

    public function hapus_foto()
    {
        $update = Headmaster::find(1);

        if($this->gambar){
            File::delete(public_path('storage/'.$update->gambar));
        }

        $update->gambar = '';
        $update->save();

        session()->flash('message', 'Foto Berhasil update');

        $this->edit();
        $this->emit('Popup');
        return redirect()->to('/admin/kepsek');
    }

    public function render()
    {
        return view('livewire.admin.kepsek.kepsek',
        [
            'staffing' => Staffing::all(),
        ]
        )->extends('layouts.admin.app')
            ->section('content');
    }
}
