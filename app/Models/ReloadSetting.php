<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReloadSetting extends Model
{
    protected $table = 'reload_settings';

    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'status',
    ];

    public static function trigger(): void
    {
        $setting = static::first();

        if ($setting) {
            $setting->update(['status' => '1']);

            return;
        }

        static::create(['status' => '1']);
    }
}
