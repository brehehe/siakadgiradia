<?php

namespace App\Http\Livewire\Admin\Penilaiandiri;

use App\Models\Myself;
use Livewire\Component;
use Livewire\WithPagination;

class Penilaiandiri extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $penilaian_diri;

    protected $messages = [
        'penilaian_diri.required' => 'Isi Kolom Penilaian Diri !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Myself::find($this->type);
            $this->penilaian_diri = $data['penilaian_diri'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->penilaian_diri = '';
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
            'penilaian_diri' => 'required',
        ]);

        Myself::create([
            'penilaian_diri' => $this->penilaian_diri,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Kurikulum Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'penilaian_diri' => 'required',
        ]);

        $update = Myself::find($this->type);

        $update->penilaian_diri = $this->penilaian_diri;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Kurikulum Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Myself::find($id);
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
        return view('livewire.admin.penilaiandiri.penilaiandiri',
        [
            'myself' => Myself::search($this->search)
                ->orderBy('penilaian_diri', 'asc')
                ->paginate($this->perPage)
        ])->extends('layouts.admin.app')
            ->section('content');
    }
}
