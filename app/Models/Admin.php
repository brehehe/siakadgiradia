<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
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
}
