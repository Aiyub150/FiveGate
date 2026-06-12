<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class PenggunaTidakDikenal extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'pengguna_tidak_dikenal';

    public $timestamps = false;

    protected $fillable = [
        'uid',
        'timestamp',
        'hasil_capture',
        'status',
        'capture_request_id',
        'nama_terdaftar',
        'role_terdaftar',
        'registered_at',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'registered_at' => 'datetime',
    ];
}
