<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tower extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('kode', 'like', '%' . $query . '%')
            ->orWhere('name_year', 'like', '%' . $query . '%')
            ->orWhere('lantai', 'like', '%' . $query . '%')
            ->orWhere('panjang', 'like', '%' . $query . '%')
            ->orWhere('tinggi', 'like', '%' . $query . '%')
            ->orWhere('lebar', 'like', '%' . $query . '%')
            ->orWhere('keterangan', 'like', '%' . $query . '%')
            ->orWhere('status', 'like', '%' . $query . '%');
    }
}
