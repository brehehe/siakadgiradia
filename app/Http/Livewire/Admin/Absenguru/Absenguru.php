<?php

namespace App\Http\Livewire\Admin\Absenguru;

use App\Http\Livewire\Admin\Detailtugas\Detailtugas;
use App\Models\Classmate;
use App\Models\Detail_timetable;
use App\Models\Teacher;
use App\Models\Teacher_absence;
use Livewire\Component;

class Absenguru extends Component
{
    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage, $search = '';

    protected $paginationTheme = 'bootstrap';

    public $kehadiran = [], $tanggal, $detail_timetable_id = [], $teacher_id = [];

    public $detail;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    protected $messages = [
        'kehadira.*.required'     => 'Isi Kolom Kehadiran !',
    ];

    public function mount()
    {
        // $detail = Teacher::all();

        // $this->teacher_id = $detail['id'];

    }

    public function resetInputFields()
    {
        $this->reset(['kehadiran']);
    }

    public function close()
    {
        $this->resetInputFields();
    }

    public function store()
    {
        $this->validate([
            'kehadiran.*'     => 'nullable',
        ]);

        $kehadiran = $this->kehadiran;

        foreach ($kehadiran as $key => $value) {
            Teacher_absence::create([
                'kehadiran'               => $kehadiran[$key],
                'tanggal'                 => $this->tanggal,
            ]);
        }


    }

    public function render()
    {
        return view(
            'livewire.admin.absenguru.absenguru',
            [
                'classmate' => Classmate::all(),
                'teacher' => Teacher::all(),
                'detailtimetable' => Detail_timetable::select(
                    'detail_timetables.*',
                    'subjects.*',
                    'teachers.*',
                    'classmates.*',
                    'timetables.*',
                    'detail_timetables.id as id_detailjadwal',
                    'teachers.id as id_guru'
                )
                    ->join('subjects', 'subjects.id', '=', 'detail_timetables.subject_id')
                    ->join('teachers', 'teachers.id', '=', 'detail_timetables.teacher_id')
                    ->join('timetables', 'timetables.id', '=', 'detail_timetables.timetable_id')
                    ->join('classmates', 'classmates.id', '=', 'timetables.classmate_id')->get(),
            ]
        )->extends('layouts.admin.app')
            ->section('content');
    }
}
