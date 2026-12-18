<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classmate extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('kode_kelas', 'like', '%' . $query . '%')
            ->orWhere('name_room', 'like', '%' . $query . '%')
            ->orWhere('nama_kelas', 'like', '%' . $query . '%')
        ;
    }

    public function room()
    {
        return $this->belongsTo('App\Models\Room');
    }
}
