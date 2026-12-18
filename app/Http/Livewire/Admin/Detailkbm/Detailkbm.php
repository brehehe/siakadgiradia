<?php

namespace App\Http\Livewire\Admin\Detailkbm;

use App\Models\Detail_journal;
use Livewire\Component;
use Livewire\WithPagination;

class Detailkbm extends Component
{
    use WithPagination;

    public $perPage = 10, $search = '';

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $type;

    public $tanggal, $materi, $keterangan;

    protected $messages = [
        'tanggal.required' => 'Isi Kolom Kategori !',
        'materi.required' => 'Isi Kolom Nama Tugas !',
        'keterangan.required' => 'Isi Kolom Mulai !',
    ];

    public function mount($id_detailjadwal, $id_guru)
    {
        $this->id_detailjadwal = $id_detailjadwal;
        $this->id_guru = $id_guru;

        $this->data = Detail_journal::where('detail_timetable_id', $id_detailjadwal)->where('teacher_id', $id_guru)->get();

    }

    public function resetInputFields()
    {
        $this->tanggal = '';
        $this->materi = '';
        $this->keterangan = '';
    }

    public function edit($id)
    {
        $data = Detail_journal::findOrFail($id);
        $this->data_id = $data['id'];
        $this->tanggal = $data['tanggal'];
        $this->materi = $data['materi'];
        $this->keterangan = $data['keterangan'];
    }

    public function close()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $this->validate([
            'tanggal' => 'required',
            'materi' => 'required',
            'keterangan' => 'required',
        ]);

        $filepath = $this->file->store('upload');

        Detail_journal::create([
            'tanggal' => $this->tanggal,
            'materi' => $this->materi,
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
            'tanggal' => 'required',
            'materi' => 'required',
            'keterangan' => 'required',
        ]);

        Detail_journal::find($this->data_id)->update([
            'tanggal' => $this->tanggal,
            'materi' => $this->materi,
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
            $data = Detail_journal::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'danger', 'message' => "Gedung Telah diupdate !"]);
        }
    }

    public function render()
    {
        return view('livewire.admin.detailkbm.detailkbm',
        [
            'detailjurnal' => Detail_journal::search($this->search)->where('detail_timetable_id', $this->id_detailjadwal)->where('teacher_id', $this->id_guru)
                    ->orderBy('id', 'asc')
                    ->paginate($this->perPage),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
