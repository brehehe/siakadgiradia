<?php

namespace App\Http\Livewire\Admin\Detaildiskusi;

use App\Models\Discussion;
use Livewire\Component;
use Livewire\WithPagination;

class Detaildiskusi extends Component
{
    use WithPagination;

    public $perPage = 10, $search = '';

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $type;

    public $judul, $isi_topic;

    protected $messages = [
        'judul.required' => 'Isi Kolom Kategori !',
        'isi_topic.required' => 'Isi Kolom Nama Tugas !',
    ];

    public function mount($id_detailjadwal, $id_guru)
    {
        $this->id_detailjadwal = $id_detailjadwal;
        $this->id_guru = $id_guru;

        $this->data = Discussion::where('detail_timetable_id', $id_detailjadwal)->where('teacher_id', $id_guru)->get();

    }

    public function resetInputFields()
    {
        $this->judul = '';
        $this->isi_topic = '';
    }

    public function edit($id)
    {
        $data = Discussion::findOrFail($id);
        $this->data_id = $data['id'];
        $this->judul = $data['judul'];
        $this->isi_topic = $data['isi_topic'];
    }

    public function close()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $this->validate([
            'judul' => 'required',
            'isi_topic' => 'required',
        ]);

        Discussion::create([
            'judul' => $this->judul,
            'isi_topic' => $this->isi_topic,
            'teacher_id' => $this->id_guru,
            'detail_timetable_id' => $this->id_detailjadwal,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Forum Telah Ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
    }

    public function update()
    {
        $this->validate([
            'judul' => 'required',
            'isi_topic' => 'required',
        ]);

        Discussion::find($this->data_id)->update([
            'judul' => $this->judul,
            'isi_topic' => $this->isi_topic,
            'detail_timetable_id' => $this->id_detailjadwal,
            'teacher_id' => $this->id_guru,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Forum Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
    }

    public function delete($id)
    {
        if ($id) {
            $data = Discussion::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'danger', 'message' => "Forum Telah diupdate !"]);
        }
    }

    public function render()
    {
        return view('livewire.admin.detaildiskusi.detaildiskusi',
        [
            'discussion' => Discussion::search($this->search)->where('detail_timetable_id', $this->id_detailjadwal)->where('teacher_id', $this->id_guru)
                    ->orderBy('id', 'asc')
                    ->paginate($this->perPage),
        ]
        )
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
