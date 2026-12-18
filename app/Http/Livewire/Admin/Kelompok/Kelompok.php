<?php

namespace App\Http\Livewire\Admin\Kelompok;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class Kelompok extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $jenis, $nama_kelompok;

    protected $messages = [
        'jenis.required' => 'Isi Kolom Jenis !',
        'nama_kelompok.required' => 'Isi Kolom Nama Kelompok !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Category::find($this->type);
            $this->jenis = $data['jenis'];
            $this->nama_kelompok = $data['nama_kelompok'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->jenis = '';
        $this->nama_kelompok = '';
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
            'jenis' => 'required',
            'nama_kelompok' => 'required',
        ]);

        Category::create([
            'jenis' => $this->jenis,
            'nama_kelompok' => $this->nama_kelompok,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Gedung Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'jenis' => 'required',
            'nama_kelompok' => 'required',
        ]);

        $update = Category::find($this->type);

        $update->jenis = $this->jenis;
        $update->nama_kelompok = $this->nama_kelompok;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Gedung Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Category::find($id);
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
            'livewire.admin.kelompok.kelompok',
            [
                'category' => Category::search($this->search)
                    ->orderBy('nama_kelompok', 'asc')
                    ->paginate($this->perPage)
            ]
        )->extends('layouts.admin.app')
            ->section('content');
    }
}
