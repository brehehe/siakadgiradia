<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function tower()
    {
        return $this->belongsTo('App\Models\Tower');
    }

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('kode', 'like', '%' . $query . '%')
            ->orWhere('name_room', 'like', '%' . $query . '%')
            ->orWhere('kapasitas_belajar', 'like', '%' . $query . '%')
            ->orWhere('kapasitas_ujian', 'like', '%' . $query . '%')
            ->orWhere('keterangan', 'like', '%' . $query . '%')
            ->orWhere('status', 'like', '%' . $query . '%');
    }
}
