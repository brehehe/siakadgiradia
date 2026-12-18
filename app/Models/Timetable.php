<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('username', 'like', '%' . $query . '%')
            ->orWhere('nama_lengkap', 'like', '%' . $query . '%')
            ->orWhere('email', 'like', '%' . $query . '%')
            ->orWhere('no_hp', 'like', '%' . $query . '%')
            ->orWhere('jabatan', 'like', '%' . $query . '%')
        ;
    }

    public function year()
    {
        return $this->belongsTo('App\Models\Year');
    }

    public function classmate()
    {
        return $this->belongsTo('App\Models\Classmate');
    }

    public function room()
    {
        return $this->belongsTo('App\Models\Room');
    }
}
