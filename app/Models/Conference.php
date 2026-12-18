<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conference extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('pertemuan', 'like', '%' . $query . '%')
            ->orWhere('judul', 'like', '%' . $query . '%')
            ->orWhere('keterangan', 'like', '%' . $query . '%')
            ->orWhere('link', 'like', '%' . $query . '%')
            ;
    }
}
