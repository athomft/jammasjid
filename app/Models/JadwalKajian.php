<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JadwalKajian extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'jadwal_kajian';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'petugas_id',
        'ustadz_custom',
        'materi',
        'tanggal',
        'waktu',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'petugas_id');
    }
}
