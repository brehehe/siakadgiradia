<?php

namespace App\Http\Livewire\Admin\Ruangan;

use App\Models\Room;
use App\Models\Tower;
use Livewire\Component;
use Livewire\WithPagination;

class Ruangan extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $kode, $tower_id, $name_room, $kapasitas_belajar, $kapasitas_ujian, $keterangan, $status;

    protected $messages = [
        'kode.required' => 'Isi Kolom Kode !',
        'tower_id.required' => 'Isi Kolom Nama Ruangan !',
        'name_room.required' => 'Isi Kolom Nama Ruangan !',
        'kapasitas_belajar.required' => 'Isi Kolom Kapasitas Belajar !',
        'kapasitas_ujian.required' => 'Isi Kolom Kapasitas Ujian !',
        'keterangan.required' => 'Isi Kolom Keterangan !',
        'status.required' => 'Isi Kolom Status !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Room::find($this->type);
            $this->kode = $data['kode'];
            $this->tower_id = $data['tower_id'];
            $this->name_room = $data['name_room'];
            $this->kapasitas_belajar = $data['kapasitas_belajar'];
            $this->kapasitas_ujian = $data['kapasitas_ujian'];
            $this->keterangan = $data['keterangan'];
            $this->status = $data['status'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->kode = '';
        $this->tower_id = '';
        $this->name_room = '';
        $this->kapasitas_belajar = '';
        $this->kapasitas_ujian = '';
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
            'tower_id' => 'required',
            'name_room' => 'required',
            'kapasitas_belajar' => 'required',
            'kapasitas_ujian' => 'required',
            'keterangan' => 'required',
            'status' => 'required',
        ]);

        Room::create([
            'kode' => $this->kode,
            'tower_id' => $this->tower_id,
            'name_room' => $this->name_room,
            'kapasitas_belajar' => $this->kapasitas_belajar,
            'kapasitas_ujian' => $this->kapasitas_ujian,
            'keterangan' => $this->keterangan,
            'status' => $this->status,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Ruangan Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'kode' => 'required',
            'tower_id' => 'required',
            'name_room' => 'required',
            'kapasitas_belajar' => 'required',
            'kapasitas_ujian' => 'required',
            'keterangan' => 'required',
            'status' => 'required',
        ]);

        $update = Room::find($this->type);

        $update->kode = $this->kode;
        $update->tower_id = $this->tower_id;
        $update->name_room = $this->name_room;
        $update->kapasitas_belajar = $this->kapasitas_belajar;
        $update->kapasitas_ujian = $this->kapasitas_ujian;
        $update->keterangan = $this->keterangan;
        $update->status = $this->status;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Ruangan Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Room::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'error', 'message' => "Ruangan Telah Dihapus !"]);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view(
            'livewire.admin.ruangan.ruangan',
            [
                'tower' => Tower::all(),
                'room' => Room::search($this->search)
                    ->orderBy('kode', 'asc')
                    ->paginate($this->perPage)
            ]
        )->extends('layouts.admin.app')
            ->section('content');
    }
}
