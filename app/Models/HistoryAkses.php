<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class HistoryAkses extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'history_akses';

    public $timestamps = false;

    protected $fillable = [
        'uid',
        'nama',
        'status',
        'timestamp',
        'hasil_capture',
        'capture_request_id',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'uid', 'uid');
    }
}
