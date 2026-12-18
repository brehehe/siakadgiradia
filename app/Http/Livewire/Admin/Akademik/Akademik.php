<?php

namespace App\Http\Livewire\Admin\Akademik;

use App\Models\Year;
use Livewire\Component;
use Livewire\WithPagination;

class Akademik extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $kode, $name_year, $keterangan, $status;

    protected $messages = [
        'kode.required' => 'Isi Kolom Kode !',
        'name_year.required' => 'Isi Kolom Nama Tahun !',
        'keterangan.required' => 'Isi Kolom Keterangan !',
        'status.required' => 'Isi Kolom Status !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;

        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Year::find($this->type);
            $this->kode = $data['kode'];
            $this->name_year = $data['name_year'];
            $this->keterangan = $data['keterangan'];
            $this->status = $data['status'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->kode = '';
        $this->name_year = '';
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
            'name_year' => 'required',
            'keterangan' => 'required',
            'status' => 'required',
        ]);

        Year::create([
            'kode' => $this->kode,
            'name_year' => $this->name_year,
            'keterangan' => $this->keterangan,
            'status' => $this->status,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Tahun Akademik Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'kode' => 'required',
            'name_year' => 'required',
            'keterangan' => 'required',
            'status' => 'required',
        ]);

        $update = Year::find($this->type);

        $update->kode = $this->kode;
        $update->name_year = $this->name_year;
        $update->keterangan = $this->keterangan;
        $update->status = $this->status;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Tahun Akademik Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Year::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'error', 'message' => "Tahun Akademik Telah Dihapus !"]);

        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.admin.akademik.akademik',
        [
            'year' => Year::search($this->search)
                ->orderBy('kode', 'asc')
                ->paginate($this->perPage)
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
