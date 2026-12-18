<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('kategori', 'like', '%' . $query . '%')
            ->orWhere('nama_tugas', 'like', '%' . $query . '%')
            ->orWhere('file', 'like', '%' . $query . '%')
            ->orWhere('mulai', 'like', '%' . $query . '%')
            ->orWhere('selesai', 'like', '%' . $query . '%')
            ->orWhere('keterangan', 'like', '%' . $query . '%')
            ;
    }
}
