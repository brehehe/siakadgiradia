<?php

namespace App\Http\Livewire\Admin\Mapel;

use App\Models\Category;
use App\Models\Curriculum;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Subject;

class Mapel extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $kode_pelajaran, $nama_mapel, $category_id, $curriculum_id, $status;

    protected $messages = [
        'kode_pelajaran.required' => 'Isi Kolom Kode Pelajaran !',
        'nama_mapel.required' => 'Isi Kolom Nama Mata Pelajaran !',
        'category_id.required' => 'Isi Kolom Kelompok Mapel !',
        'curriculum_id.required' => 'Isi Kolom Kurikulum !',
        'status.required' => 'Isi Kolom Status !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Subject::find($this->type);
            $this->kode_pelajaran = $data['kode_pelajaran'];
            $this->nama_mapel = $data['nama_mapel'];
            $this->category_id = $data['category_id'];
            $this->curriculum_id = $data['curriculum_id'];
            $this->status = $data['status'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->kode_pelajaran = '';
        $this->nama_mapel = '';
        $this->category_id = '';
        $this->curriculum_id = '';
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
            'kode_pelajaran' => 'required',
            'nama_mapel' => 'required',
            'category_id' => 'required',
            'curriculum_id' => 'required',
            'status' => 'required',
        ]);

        Subject::create([
            'kode_pelajaran' => $this->kode_pelajaran,
            'nama_mapel' => $this->nama_mapel,
            'category_id' => $this->category_id,
            'curriculum_id' => $this->curriculum_id,
            'status' => $this->status,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Mata Pelajaran Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'kode_pelajaran' => 'required',
            'nama_mapel' => 'required',
            'category_id' => 'required',
            'curriculum_id' => 'required',
            'status' => 'required',
        ]);

        $update = Subject::find($this->type);

        $update->kode_pelajaran = $this->kode_pelajaran;
        $update->nama_mapel = $this->nama_mapel;
        $update->category_id = $this->category_id;
        $update->curriculum_id = $this->curriculum_id;
        $update->status = $this->status;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Mata Pelajaran Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Subject::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'error', 'message' => "Mata Pelajaran Telah Dihapus !"]);
        }
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view(
            'livewire.admin.mapel.mapel',
            [
                'category' => Category::all(),
                'curriculum' => Curriculum::all(),
                'subject' => Subject::search($this->search)
                    ->orderBy('nama_mapel', 'asc')
                    ->paginate($this->perPage)
            ]
        )->extends('layouts.admin.app')
            ->section('content');
    }
}
