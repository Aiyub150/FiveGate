<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class CaptureRequest extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'capture_requests';

    public $timestamps = false;

    protected $fillable = [
        'uid',
        'nama',
        'role',
        'timestamp',
        'registered',
        'status',
        'target_collection',
        'response_command',
        'hasil_capture',
        'completed_at',
        'stored_collection',
        'stored_id',
        'source_payload',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'completed_at' => 'datetime',
        'registered' => 'boolean',
    ];
}
