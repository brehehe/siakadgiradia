<?php

namespace App\Http\Livewire\Admin\Jadwalpelajaran;

use App\Models\Classmate;
use App\Models\Room;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Models\Year;
use Livewire\Component;
use Livewire\WithPagination;

class Jadwalpelajaran extends Component
{
    use WithPagination;

    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $type;

    public $year_id, $classmate_id, $room_id, $status;

    protected $messages = [
        'year_id.required' => 'Isi Kolom Kode !',
        'classmate_id.required' => 'Isi Kolom Nama Gedung !',
        'room_id.required' => 'Isi Kolom Lantai !',
        'status.required' => 'Isi Kolom Status !',
    ];

    public function mount($type)
    {
        if ($type == 'data' || $type == 'tambah') {

            $this->type = $type;
        } elseif (is_numeric($type)) {

            $this->type = $type;

            $data = Timetable::find($this->type);
            $this->year_id = $data['year_id'];
            $this->classmate_id = $data['classmate_id'];
            $this->room_id = $data['room_id'];
            $this->status = $data['status'];
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->year_id = '';
        $this->classmate_id = '';
        $this->room_id = '';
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
            'year_id' => 'required',
            'classmate_id' => 'required',
            'room_id' => 'required',
            'status' => 'required',
        ]);

        Timetable::create([
            'year_id' => $this->year_id,
            'classmate_id' => $this->classmate_id,
            'room_id' => $this->room_id,
            'status' => $this->status,
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Gedung Telah ditambah !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'year_id' => 'required',
            'classmate_id' => 'required',
            'room_id' => 'required',
            'status' => 'required',
        ]);

        $update = Timetable::find($this->type);

        $update->year_id = $this->year_id;
        $update->classmate_id = $this->classmate_id;
        $update->room_id = $this->room_id;
        $update->status = $this->status;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'warning', 'message' => "Gedung Telah diupdate !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Timetable::find($id);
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
            'livewire.admin.jadwalpelajaran.jadwalpelajaran',
            [
                'year' => Year::all(),
                'classmate' => Classmate::all(),
                'teacher' => Teacher::all(),
                'room' => Room::all(),
                'subject' => Subject::all(),
                'timetable' => Timetable::search($this->search)
                    ->orderBy('id', 'asc')
                    ->paginate($this->perPage)
            ]
        )->extends('layouts.admin.app')
            ->section('content');
    }
}
