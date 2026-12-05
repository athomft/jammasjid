<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerwaktuShalat extends Model
{
    use HasFactory;

    protected $table = 'perwaktu_shalat';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'jeda_iqomah',
        'jeda_layar_mati',
        'penyesuaian',
        'konten',
        'konten_id',
    ];

    protected $casts = [
        'konten' => 'array',
    ];
}
