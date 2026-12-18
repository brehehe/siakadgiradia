<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function curriculum()
    {
        return $this->belongsTo('App\Models\Curriculum');
    }

    public function category()
    {
        return $this->belongsTo('App\Models\Category');
    }

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('kode_pelajaran', 'like', '%' . $query . '%')
            ->orWhere('nama_mapel', 'like', '%' . $query . '%');
    }
}
