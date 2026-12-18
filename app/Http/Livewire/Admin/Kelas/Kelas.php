<?php

namespace App\Http\Livewire\Admin\Kelas;

use App\Models\Classmate;
use App\Models\Room;
use Livewire\Component;
use Livewire\WithPagination;

use function GuzzleHttp\Promise\all;

class Kelas extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $kode_kelas, $room_id, $nama_kelas;

    protected $messages = [
        'kode_kelas.required' => 'Isi Kolom Kode Kelas !',
        'room_id.required' => 'Isi Kolom Nama Ruangan !',
        'nama_kelas.required' => 'Isi Kolom Nama Kelas !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Classmate::find($this->type);
            $this->kode_kelas = $data['kode_kelas'];
            $this->room_id = $data['room_id'];
            $this->nama_kelas = $data['nama_kelas'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->kode_kelas = '';
        $this->room_id = '';
        $this->nama_kelas = '';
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
            'kode_kelas' => 'required',
            'room_id' => 'required',
            'nama_kelas' => 'required',
        ]);

        Classmate::create([
            'kode_kelas' => $this->kode_kelas,
            'room_id' => $this->room_id,
            'nama_kelas' => $this->nama_kelas,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Gedung Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'kode_kelas' => 'required',
            'room_id' => 'required',
            'nama_kelas' => 'required',
        ]);

        $update = Classmate::find($this->type);

        $update->kode_kelas = $this->kode_kelas;
        $update->room_id = $this->room_id;
        $update->nama_kelas = $this->nama_kelas;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Gedung Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Classmate::find($id);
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
            'livewire.admin.kelas.kelas',
            [
                'room' => Room::all(),
                'classmate' => Classmate::search($this->search)
                    ->select('rooms.*','classmates.*','classmates.id as id_kelas')
                    ->join('rooms', 'rooms.id', '=', 'classmates.room_id')
                    ->orderBy('nama_kelas', 'asc')
                    ->paginate($this->perPage)
            ]
        )->extends('layouts.admin.app')
            ->section('content');
    }
}
