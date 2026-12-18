<?php

namespace App\Http\Livewire\Admin\Detailjadwal;

use App\Models\Detail_timetable;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Timetable;
use Livewire\Component;

class Detailjadwal extends Component
{
    public $type, $data_id, $data;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $mulai, $selesai, $teacher_id, $subject_id, $hari, $status;

    public $perPage = 10, $search = '';

    protected $messages = [
        'mulai.required' => 'Isi Kolom Jam Mulai !',
        'selesai.required' => 'Isi Kolom Jam Selesai !',
        'teacher_id.required' => 'Isi Kolom Nama Guru !',
        'subject_id.required' => 'Isi Kolom Mata Pelajaran !',
        'hari.required' => 'Isi Kolom Hari !',
        'status.required' => 'Isi Kolom Status !',
    ];

    public function mount($type)
    {
        $this->type = $type;

        $this->data = Detail_timetable::where('timetable_id', $type)->get();
    }

    public function resetInputFields()
    {
        $this->mulai = '';
        $this->selesai = '';
        $this->teacher_id = '';
        $this->subject_id = '';
        $this->hari = '';
        $this->status = '';
    }

    public function close()
    {
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $data = Detail_timetable::findOrFail($id);
        $this->data_id = $data['id'];
        $this->mulai = $data['mulai'];
        $this->selesai = $data['selesai'];
        $this->teacher_id = $data['teacher_id'];
        $this->subject_id = $data['subject_id'];
        $this->hari = $data['hari'];
        $this->status = $data['status'];
    }

    public function store()
    {
        $this->validate([
            'mulai' => 'required',
            'selesai' => 'required',
            'teacher_id' => 'required',
            'subject_id' => 'required',
            'hari' => 'required',
            'status' => 'required',
        ]);

        Detail_timetable::create([
            'timetable_id' => $this->type,
            'mulai' => $this->mulai,
            'selesai' => $this->selesai,
            'teacher_id' => $this->teacher_id,
            'subject_id' => $this->subject_id,
            'hari' => $this->hari,
            'status' => $this->status,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Gedung Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
    }

    public function update()
    {
        $this->validate([
            'mulai' => 'required',
            'selesai' => 'required',
            'teacher_id' => 'required',
            'subject_id' => 'required',
            'hari' => 'required',
            'status' => 'required',
        ]);

        Detail_timetable::find($this->data_id)->update([
            'mulai' => $this->mulai,
            'selesai' => $this->selesai,
            'teacher_id' => $this->teacher_id,
            'subject_id' => $this->subject_id,
            'hari' => $this->hari,
            'status' => $this->status,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Gedung Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
    }

    public function delete($id)
    {
        if ($id) {
            $data = Detail_timetable::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'danger', 'message' => "Gedung Telah diupdate !"]);
        }
    }

    public function render()
    {
        return view(
            'livewire.admin.detailjadwal.detailjadwal',
            [
                'teacher' => Teacher::all(),
                'subject' => Subject::all(),
                'detail_timetable' => Detail_timetable::search($this->search)->where('timetable_id', $this->type)
                    ->orderBy('id', 'asc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
