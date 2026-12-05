<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Masjid extends Model
{
    use HasFactory;

    protected $table = 'masjid';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'invoice',
        'sn_hit',
        'sd_hit',
        'data',
        'tema',
        'nama',
        'alamat',
        'updated_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
