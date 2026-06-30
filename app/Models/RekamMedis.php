<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    protected $table = 'rekam_medis';

    protected $fillable = [
        'antrian_id',
        'diagnosa',
        'tindakan',
        'catatan',
    ];

    public function antrian()
    {
        return $this->belongsTo(Antrian::class);
    }

    public function reseps()
    {
        return $this->hasMany(Resep::class);
    }
}