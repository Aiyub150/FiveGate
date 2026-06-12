<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Pengguna extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'pengguna';

    public $timestamps = false;

    protected $fillable = [
        'uid',
        'nama',
        'role',
        'hasil_capture',
    ];

    public function historyAkses()
    {
        return $this->hasMany(HistoryAkses::class, 'uid', 'uid');
    }
}
