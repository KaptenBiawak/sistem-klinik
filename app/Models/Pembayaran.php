<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'antrian_id',
        'biaya_periksa',
        'biaya_obat',
        'total',
        'status',
        'metode',
    ];

    public function antrian()
    {
        return $this->belongsTo(Antrian::class);
    }
}