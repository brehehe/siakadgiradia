<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('dari', 'like', '%' . $query . '%')
            ->orWhere('sampai', 'like', '%' . $query . '%')
            ->orWhere('grade', 'like', '%' . $query . '%')
            ->orWhere('keterangan', 'like', '%' . $query . '%')
            ;
    }
}
