<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Background extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'backgrounds';

    protected $primaryKey = 'id';

    public $timestamps = true;

    const UPDATED_AT = null;

    protected $fillable = [
        'tipe',
        'file',
        'created_by',
        'status',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
        'created_at' => 'datetime',
    ];
}
