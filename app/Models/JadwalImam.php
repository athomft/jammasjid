<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalImam extends Model
{
    use HasFactory;

    protected $table = 'jadwal_imam';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'hari',
        'subuh',
        'dzuhur',
        'ashar',
        'maghrib',
        'isya',
    ];
}
