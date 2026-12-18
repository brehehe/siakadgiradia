<?php

namespace App\Http\Livewire\Admin\Identitas;

use App\Models\School_identity;
use Livewire\Component;

class Identitas extends Component
{
    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $school_name, $npsn, $nss, $school_address, $kode_pos, $no_telp, $data_id, $edit, $kelurahan, $kecamatan, $kabupaten_kota, $provinsi, $website, $email;

    protected $messages = [
        'school_name.required' => 'Isi Kolom Nama Sekolah !',
        'npsn.required' => 'Isi Kolom NPSN !',
        'nss.required' => 'Isi Kolom NSS !',
        'school_address.required' => 'Isi Kolom Alamat Sekolah !',
        'kode_pos.required' => 'Isi Kolom Kode Pos !',
        'no_telp.required' => 'Isi Kolom Nomor Telpon !',
        'kelurahan.required' => 'Isi Kolom Kelurahan !',
        'kecamatan.required' => 'Isi Kolom Kecamatan !',
        'kabupaten_kota.required' => 'Isi Kolom Kabupaten / Kota !',
        'provinsi.required' => 'Isi Kolom Provinsi !',
        'website.required' => 'Isi Kolom Website !',
        'email.required' => 'Isi Kolom E-Mail !',
    ];

    public function edit()
    {
        if (empty($this->edit)) {

            $this->edit = '1';

        } elseif ($this->edit == '1') {

            $this->edit = '';

        }
    }

    public function mount()
    {
        $school = School_identity::find(1);
        $this->school_name = $school['school_name'];
        $this->npsn = $school['npsn'];
        $this->nss = $school['nss'];
        $this->school_address = $school['school_address'];
        $this->kode_pos = $school['kode_pos'];
        $this->no_telp = $school['no_telp'];
        $this->kelurahan = $school['kelurahan'];
        $this->kecamatan = $school['kecamatan'];
        $this->kabupaten_kota = $school['kabupaten_kota'];
        $this->provinsi = $school['provinsi'];
        $this->website = $school['website'];
        $this->email = $school['email'];
    }

    public function render()
    {
        return view('livewire.admin.identitas.identitas')
            ->extends('layouts.admin.app')
            ->section('content');
    }

    public function update()
    {
        $this->validate([
            'school_name' => 'required',
            'npsn' => 'required',
            'nss' => 'required',
            'school_address' => 'required',
            'kode_pos' => 'required',
            'no_telp' => 'required',
            'kelurahan' => 'required',
            'kecamatan' => 'required',
            'kabupaten_kota' => 'required',
            'provinsi' => 'required',
            'website' => 'required',
            'email' => 'required',
        ]);

        School_identity::find(1)->update([
            'school_name' => $this->school_name,
            'npsn' => $this->npsn,
            'nss' => $this->nss,
            'school_address' => $this->school_address,
            'kode_pos' => $this->kode_pos,
            'no_telp' => $this->no_telp,
            'kelurahan' => $this->kelurahan,
            'kecamatan' => $this->kecamatan,
            'kabupaten_kota' => $this->kabupaten_kota,
            'provinsi' => $this->provinsi,
            'website' => $this->website,
            'email' => $this->email,
        ]);

        session()->flash('message', 'Identitas Sekolah Berhasil Di update.');

        $this->edit();
        $this->emit('Popup');
        return redirect()->to('/admin/identitas');
    }
}
