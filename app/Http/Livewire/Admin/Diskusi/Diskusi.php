<?php

namespace App\Http\Livewire\Admin\Diskusi;

use App\Models\Classmate;
use App\Models\Detail_timetable;
use App\Models\Teacher;
use Livewire\Component;

class Diskusi extends Component
{
    public $application = 'SIAKAD', $title = 'Halaman Utama';

    public $perPage = 10, $search = '';

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view(
            'livewire.admin.diskusi.diskusi',
            [
                'classmate' => Classmate::all(),
                'teacher' => Teacher::all(),
                'detailtimetable' => Detail_timetable::search($this->search)
                    ->select(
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
                    ->join('classmates', 'classmates.id', '=', 'timetables.classmate_id')
                    ->paginate($this->perPage)
            ]
        )->extends('layouts.admin.app')
            ->section('content');
    }
}
