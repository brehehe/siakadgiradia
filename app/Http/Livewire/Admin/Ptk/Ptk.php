<?php

namespace App\Http\Livewire\Admin\Ptk;

use App\Models\Riset;
use Livewire\Component;
use Livewire\WithPagination;

class Ptk extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $name_ptk, $keterangan;

    protected $messages = [
        'name_ptk.required' => 'Isi Kolom Nama PTK !',
        'keterangan.required' => 'Isi Kolom Keterangan !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Riset::find($this->type);
            $this->name_ptk = $data['name_ptk'];
            $this->keterangan = $data['keterangan'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->name_ptk = '';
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
            'name_ptk' => 'required',
            'keterangan' => 'required',
        ]);

        Riset::create([
            'name_ptk' => $this->name_ptk,
            'keterangan' => $this->keterangan,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Kurikulum Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'name_ptk' => 'required',
            'keterangan' => 'required',
        ]);

        $update = Riset::find($this->type);

        $update->name_ptk = $this->name_ptk;
        $update->keterangan = $this->keterangan;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Kurikulum Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Riset::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'error', 'message' => "Kurikulum Telah Dihapus !"]);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.admin.ptk.ptk',
        [
            'ptk' => Riset::search($this->search)
                ->orderBy('name_ptk', 'asc')
                ->paginate($this->perPage)
        ]
        )->extends('layouts.admin.app')
            ->section('content');
    }
}
