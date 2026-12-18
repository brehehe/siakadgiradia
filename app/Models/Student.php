<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public static function search($query)
    {
        return empty($query) ? static::query()
            : static::where('NISN', 'like', '%' . $query . '%')
            ->orWhere('email', 'like', '%' . $query . '%')
            ->orWhere('nama_lengkap', 'like', '%' . $query . '%')
            ->orWhere('tempat_lahir', 'like', '%' . $query . '%')
            ->orWhere('tanggal_lahir', 'like', '%' . $query . '%')
            ->orWhere('jenis_kelamin', 'like', '%' . $query . '%')
            ->orWhere('agama', 'like', '%' . $query . '%')
            ->orWhere('alamat', 'like', '%' . $query . '%')
        ;
    }

}
