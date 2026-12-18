<?php

namespace App\Http\Livewire\Admin\Statuskepegawaian;

use App\Models\Staffing;
use Livewire\Component;
use Livewire\WithPagination;

class Statuskepegawaian extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $status_kepegawaian, $keterangan;

    protected $messages = [
        'status_kepegawaian.required' => 'Isi Kolom Status Kepegawian !',
        'keterangan.required' => 'Isi Kolom Keterangan !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Staffing::find($this->type);
            $this->status_kepegawaian = $data['status_kepegawaian'];
            $this->keterangan = $data['keterangan'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->status_kepegawaian = '';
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
            'status_kepegawaian' => 'required',
            'keterangan' => 'required',
        ]);

        Staffing::create([
            'status_kepegawaian' => $this->status_kepegawaian,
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
            'status_kepegawaian' => 'required',
            'keterangan' => 'required',
        ]);

        $update = Staffing::find($this->type);

        $update->status_kepegawaian = $this->status_kepegawaian;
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
            $data = Staffing::find($id);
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
        return view('livewire.admin.statuskepegawaian.statuskepegawaian',
        [
            'staffing' => Staffing::search($this->search)
                ->orderBy('status_kepegawaian', 'asc')
                ->paginate($this->perPage)
        ])->extends('layouts.admin.app')
            ->section('content');
    }
}
