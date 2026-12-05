<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Konten extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'konten';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'posisi',
        'arab',
        'teks',
        'quoted_by',
        'masa_tayang',
        'tgl_mulai',
        'tgl_selesai',
        'durasi',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tgl_mulai' => 'datetime',
        'tgl_selesai' => 'datetime',
        'deleted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
