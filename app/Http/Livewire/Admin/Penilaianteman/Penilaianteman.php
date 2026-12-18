<?php

namespace App\Http\Livewire\Admin\Penilaianteman;

use App\Models\Friend;
use Livewire\Component;
use Livewire\WithPagination;

class Penilaianteman extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $penilaian_teman;

    protected $messages = [
        'penilaian_teman.required' => 'Isi Kolom Penilaian Teman !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Friend::find($this->type);
            $this->penilaian_teman = $data['penilaian_teman'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->penilaian_teman = '';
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
            'penilaian_teman' => 'required',
        ]);

        Friend::create([
            'penilaian_teman' => $this->penilaian_teman,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Penilaian Teman Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'penilaian_teman' => 'required',
        ]);

        $update = Friend::find($this->type);

        $update->penilaian_teman = $this->penilaian_teman;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Penilaian Teman Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Friend::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'error', 'message' => "Penilaian Teman Telah Dihapus !"]);

        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.admin.penilaianteman.penilaianteman',
        [
            'friend' => Friend::search($this->search)
                ->orderBy('penilaian_teman', 'asc')
                ->paginate($this->perPage)
        ])->extends('layouts.admin.app')
            ->section('content');
    }
}
