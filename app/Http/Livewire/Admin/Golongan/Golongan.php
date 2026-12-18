<?php

namespace App\Http\Livewire\Admin\Golongan;

use App\Models\Group;
use Livewire\Component;
use Livewire\WithPagination;

class Golongan extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $name_group, $keterangan;

    protected $messages = [
        'name_group.required' => 'Isi Kolom Nama Golongan !',
        'keterangan.required' => 'Isi Kolom Keterangan !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Group::find($this->type);
            $this->name_group = $data['name_group'];
            $this->keterangan = $data['keterangan'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->name_group = '';
        $this->keterangan = '';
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
            'name_group' => 'required',
            'keterangan' => 'required',
        ]);

        Group::create([
            'name_group' => $this->name_group,
            'keterangan' => $this->keterangan,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Golongan Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'name_group' => 'required',
            'keterangan' => 'required',
        ]);

        $update = Group::find($this->type);

        $update->name_group = $this->name_group;
        $update->keterangan = $this->keterangan;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Golongan Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Group::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'error', 'message' => "Golongan Telah Dihapus !"]);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view(
            'livewire.admin.golongan.golongan',
            [
                'group' => Group::search($this->search)
                    ->orderBy('name_group', 'asc')
                    ->paginate($this->perPage)
            ]
        )->extends('layouts.admin.app')
            ->section('content');
    }
}
