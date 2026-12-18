<?php

namespace App\Http\Livewire\Admin\Live;

use App\Models\Conference;
use Livewire\Component;
use Livewire\WithPagination;

class Live extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $pertemuan, $judul, $keterangan, $link;

    protected $messages = [
        'pertemuan.required' => 'Isi Kolom Kode !',
        'judul.required' => 'Isi Kolom Nama Gedung !',
        'keterangan.required' => 'Isi Kolom Lantai !',
        'link.required' => 'Isi Kolom Panjang !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Conference::find($this->type);
            $this->pertemuan = $data['pertemuan'];
            $this->judul = $data['judul'];
            $this->keterangan = $data['keterangan'];
            $this->link = $data['link'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->pertemuan = '';
        $this->judul = '';
        $this->keterangan = '';
        $this->link = '';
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
            'pertemuan' => 'required',
            'judul' => 'required',
            'keterangan' => 'required',
            'link' => 'required',
        ]);

        Conference::create([
            'pertemuan' => $this->pertemuan,
            'judul' => $this->judul,
            'keterangan' => $this->keterangan,
            'link' => $this->link,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Gedung Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'pertemuan' => 'required',
            'judul' => 'required',
            'keterangan' => 'required',
            'link' => 'required',
        ]);

        $update = Conference::find($this->type);

        $update->pertemuan = $this->pertemuan;
        $update->judul = $this->judul;
        $update->keterangan = $this->keterangan;
        $update->link = $this->link;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Gedung Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Conference::find($id);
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
        return view('livewire.admin.live.live',
        [
            'conference' => Conference::search($this->search)
                ->orderBy('status_kepegawaian', 'asc')
                ->paginate($this->perPage)
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
