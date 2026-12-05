<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaktuShalatSetting extends Model
{
    use HasFactory;

    protected $table = 'waktu_shalat_settings';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'timezone',
        'latitude',
        'longitude',
        'ketinggian_laut',
        'sudut_fajar',
        'sudut_malam',
        'time_zone',
        'mazhab',
        'updated_by',
    ];
}
