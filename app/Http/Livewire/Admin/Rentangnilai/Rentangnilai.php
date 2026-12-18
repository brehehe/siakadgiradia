<?php

namespace App\Http\Livewire\Admin\Rentangnilai;

use App\Models\Grade;
use Livewire\Component;
use Livewire\WithPagination;

class Rentangnilai extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $dari, $sampai, $nilai, $keterangan;

    protected $messages = [
        'dari.required' => 'Isi Kolom Kode !',
        'sampai.required' => 'Isi Kolom Nama Rentang Nilai !',
        'nilai.required' => 'Isi Kolom Lantai !',
        'keterangan.required' => 'Isi Kolom Panjang !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Grade::find($this->type);
            $this->dari = $data['dari'];
            $this->sampai = $data['sampai'];
            $this->nilai = $data['nilai'];
            $this->keterangan = $data['keterangan'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->dari = '';
        $this->sampai = '';
        $this->nilai = '';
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
            'dari' => 'required',
            'sampai' => 'required',
            'nilai' => 'required',
            'keterangan' => 'required',
        ]);

        Grade::create([
            'dari' => $this->dari,
            'sampai' => $this->sampai,
            'nilai' => $this->nilai,
            'keterangan' => $this->keterangan,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Rentang Nilai Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'dari' => 'required',
            'sampai' => 'required',
            'nilai' => 'required',
            'keterangan' => 'required',
        ]);

        $update = Grade::find($this->type);

        $update->dari = $this->dari;
        $update->sampai = $this->sampai;
        $update->nilai = $this->nilai;
        $update->keterangan = $this->keterangan;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Rentang Nilai Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Grade::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'error', 'message' => "Rentang Nilai Telah Dihapus !"]);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view(
            'livewire.admin.rentangnilai.rentangnilai',
            [
                'grade' => Grade::search($this->search)
                    ->orderBy('dari', 'asc')
                    ->paginate($this->perPage)
            ]
        )->extends('layouts.admin.app')
            ->section('content');
    }
}
