<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PetugasJumat extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'petugas_jumat';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'tanggal',
        'khatib',
        'imam',
        'muadzin_1',
        'muadzin_2',
        'created_by',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function khatibPetugas()
    {
        return $this->belongsTo(Petugas::class, 'khatib');
    }

    public function imamPetugas()
    {
        return $this->belongsTo(Petugas::class, 'imam');
    }

    public function muadzin1Petugas()
    {
        return $this->belongsTo(Petugas::class, 'muadzin_1');
    }

    public function muadzin2Petugas()
    {
        return $this->belongsTo(Petugas::class, 'muadzin_2');
    }
}
