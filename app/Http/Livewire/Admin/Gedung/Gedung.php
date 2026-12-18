<?php

namespace App\Http\Livewire\Admin\Gedung;

use App\Models\Tower;
use Livewire\Component;
use Livewire\WithPagination;

class Gedung extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $kode, $name_tower, $lantai, $panjang, $tinggi, $lebar, $keterangan, $status;

    protected $messages = [
        'kode.required' => 'Isi Kolom Kode !',
        'name_tower.required' => 'Isi Kolom Nama Gedung !',
        'lantai.required' => 'Isi Kolom Lantai !',
        'panjang.required' => 'Isi Kolom Panjang !',
        'tinggi.required' => 'Isi Kolom Tinggi !',
        'lebar.required' => 'Isi Kolom Lebar !',
        'keterangan.required' => 'Isi Kolom Keterangan !',
        'status.required' => 'Isi Kolom Status !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Tower::find($this->type);
            $this->kode = $data['kode'];
            $this->name_tower = $data['name_tower'];
            $this->lantai = $data['lantai'];
            $this->panjang = $data['panjang'];
            $this->tinggi = $data['tinggi'];
            $this->lebar = $data['lebar'];
            $this->keterangan = $data['keterangan'];
            $this->status = $data['status'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->kode = '';
        $this->name_tower = '';
        $this->lantai = '';
        $this->panjang = '';
        $this->tinggi = '';
        $this->lebar = '';
        $this->keterangan = '';
        $this->status = '';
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
            'kode' => 'required',
            'name_tower' => 'required',
            'lantai' => 'required',
            'panjang' => 'required',
            'tinggi' => 'required',
            'lebar' => 'required',
            'keterangan' => 'required',
            'status' => 'required',
        ]);

        Tower::create([
            'kode' => $this->kode,
            'name_tower' => $this->name_tower,
            'lantai' => $this->lantai,
            'panjang' => $this->panjang,
            'tinggi' => $this->tinggi,
            'lebar' => $this->lebar,
            'keterangan' => $this->keterangan,
            'status' => $this->status,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Gedung Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'kode' => 'required',
            'name_tower' => 'required',
            'lantai' => 'required',
            'panjang' => 'required',
            'tinggi' => 'required',
            'lebar' => 'required',
            'keterangan' => 'required',
            'status' => 'required',
        ]);

        $update = Tower::find($this->type);

        $update->kode = $this->kode;
        $update->name_tower = $this->name_tower;
        $update->lantai = $this->lantai;
        $update->panjang = $this->panjang;
        $update->tinggi = $this->tinggi;
        $update->lebar = $this->lebar;
        $update->keterangan = $this->keterangan;
        $update->status = $this->status;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Gedung Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Tower::find($id);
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
            'livewire.admin.gedung.gedung',
            [
                'tower' => Tower::search($this->search)
                    ->orderBy('kode', 'asc')
                    ->paginate($this->perPage)
            ]
        )->extends('layouts.admin.app')
            ->section('content');
    }
}
