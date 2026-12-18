<?php

namespace App\Http\Livewire\Admin\Detailtugas;

use App\Models\Detail_timetable;
use App\Models\Task;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use File;

class Detailtugas extends Component
{
    use WithPagination, WithFileUploads;

    public $perPage = 10, $search = '';

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $type;

    public $kategori, $nama_tugas, $file, $mulai, $selesai, $keterangan;

    protected $messages = [
        'kategori.required' => 'Isi Kolom Kategori !',
        'nama_tugas.required' => 'Isi Kolom Nama Tugas !',
        'file.required' => 'Isi Kolom File !',
        'file.mimes' => 'Upload File Menggunakan jpg,jpeg,png,bmp,gif,svg,webp,pdf,docx',
        'file.max' => 'Upload Max File 100mb',
        'mulai.required' => 'Isi Kolom Mulai !',
        'selesai.required' => 'Isi Kolom Selesai !',
        'keterangan.required' => 'Isi Kolom Keterangan !',
    ];

    public function mount($id_detailjadwal, $id_guru)
    {
        $this->id_detailjadwal = $id_detailjadwal;
        $this->id_guru = $id_guru;

        $this->data = Task::where('detail_timetable_id', $id_detailjadwal)->where('teacher_id', $id_guru)->get();

    }

    public function resetInputFields()
    {
        $this->kategori = '';
        $this->nama_tugas = '';
        $this->file = '';
        $this->mulai = '';
        $this->selesai = '';
        $this->keterangan  = '';
    }

    public function edit($id)
    {
        $data = Task::findOrFail($id);
        $this->data_id = $data['id'];
        $this->kategori = $data['kategori'];
        $this->nama_tugas = $data['nama_tugas'];
        $this->file = $data['file'];
        $this->mulai = $data['mulai'];
        $this->selesai = $data['selesai'];
        $this->keterangan = $data['keterangan'];
    }

    public function close()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $this->validate([
            'kategori' => 'required',
            'nama_tugas' => 'required',
            'file' => 'required|max:1024000|mimes:jpg,jpeg,png,bmp,gif,svg,webp,pdf,docx',
            'mulai' => 'required',
            'selesai' => 'required',
            'keterangan' => 'required',
        ]);

        $filepath = $this->file->store('upload');

        Task::create([
            'kategori' => $this->kategori,
            'nama_tugas' => $this->nama_tugas,
            'file' => $filepath,
            'mulai' => $this->mulai,
            'selesai' => $this->selesai,
            'keterangan' => $this->keterangan,
            'teacher_id' => $this->id_guru,
            'detail_timetable_id' => $this->id_detailjadwal,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Gedung Telah Ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
    }

    public function update()
    {
        $this->validate([
            'kategori' => 'required',
            'nama_tugas' => 'required',
            'file' => 'required',
            'mulai' => 'required',
            'selesai' => 'required',
            'keterangan' => 'required',
        ]);

        $update            = Task::find($this->data_id);

        if ($this->file) {
            File::delete(public_path('storage/' . $update->file));
            $filepath     = $this->file->store('upload');
            $update->file = $filepath;
        }

        Task::find($this->data_id)->update([
            'kategori' => $this->kategori,
            'nama_tugas' => $this->nama_tugas,
            'mulai' => $this->mulai,
            'selesai' => $this->selesai,
            'keterangan' => $this->keterangan,
            'teacher_id' => $this->id_guru,
            'detail_timetable_id' => $this->id_detailjadwal,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Gedung Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
    }

    public function delete($id)
    {
        if ($id) {
            $data = Task::find($id);
            File::delete(public_path('storage/' . $data->file));
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'danger', 'message' => "Gedung Telah diupdate !"]);
        }
    }

    public function render()
    {
        return view('livewire.admin.detailtugas.detailtugas',
        [
            'task' => Task::search($this->search)->where('detail_timetable_id', $this->id_detailjadwal)->where('teacher_id', $this->id_guru)
                    ->orderBy('id', 'asc')
                    ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content')
        ;
    }
}
