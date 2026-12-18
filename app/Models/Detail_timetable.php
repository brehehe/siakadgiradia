<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detail_timetable extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('mulai', 'like', '%' . $query . '%')
            ->orWhere('selesai', 'like', '%' . $query . '%')
            ->orWhere('teacher_id', 'like', '%' . $query . '%')
            ->orWhere('subject_id', 'like', '%' . $query . '%')
            ->orWhere('hari', 'like', '%' . $query . '%')
            ->orWhere('status', 'like', '%' . $query . '%')
            ;
    }

    public function teacher()
    {
        return $this->belongsTo('App\Models\Teacher');
    }

    public function subject()
    {
        return $this->belongsTo('App\Models\Subject');
    }
}
