<?php

namespace App\Http\Livewire\Admin\Kurikulum;

use App\Models\Curriculum;
use Livewire\Component;
use Livewire\WithPagination;

class Kurikulum extends Component
{

    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $name_curriculum, $status;

    protected $messages = [
        'name_curriculum.required' => 'Isi Kolom Nama Kurikulum !',
        'status.required' => 'Isi Kolom Status !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Curriculum::find($this->type);
            $this->name_curriculum = $data['name_curriculum'];
            $this->status = $data['status'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->name_curriculum = '';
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
            'name_curriculum' => 'required',
            'status' => 'required',
        ]);

        Curriculum::create([
            'name_curriculum' => $this->name_curriculum,
            'status' => $this->status,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Kurikulum Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'name_curriculum' => 'required',
            'status' => 'required',
        ]);

        $update = Curriculum::find($this->type);

        $update->name_curriculum = $this->name_curriculum;
        $update->status = $this->status;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Kurikulum Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Curriculum::find($id);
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
        return view(
            'livewire.admin.kurikulum.kurikulum',
            [
                'curriculum' => Curriculum::search($this->search)
                    ->orderBy('name_curriculum', 'asc')
                    ->paginate($this->perPage)
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
