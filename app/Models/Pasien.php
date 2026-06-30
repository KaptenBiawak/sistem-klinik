<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $fillable = [
        'user_id',
        'no_rm',
        'nama',
        'nik',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'no_telp',
    ];

    public function antrians()
    {
        return $this->hasMany(Antrian::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}