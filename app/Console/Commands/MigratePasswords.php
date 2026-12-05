<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MigratePasswords extends Command
{
    protected $signature = 'auth:migrate-passwords {--password= : Kata sandi baru untuk semua user yang dimigrasi}';

    protected $description = 'Migrate MD5 passwords to bcrypt';

    public function handle()
    {
        $users = User::get();
        $count = 0;
        $provided = $this->option('password');

        foreach ($users as $user) {
            if (strlen($user->password) !== 32 || ! ctype_xdigit($user->password)) {
                continue;
            }

            $newPassword = $provided ?: Str::random(16);

            $user->password = Hash::make($newPassword);
            $user->save();

            $this->info("Migrated: {$user->uid} ({$user->nama})".($provided ? '' : " — password: {$newPassword}"));
            $count++;
        }

        $this->info("Migrated {$count} passwords from MD5 to bcrypt.");

        if ($count > 0 && ! $provided) {
            $this->warn('Kata sandi acak hanya ditampilkan satu kali di atas dan tidak dapat dipulihkan.');
            $this->line('Ulangi perintah dengan opsi --password untuk menetapkan kata sandi yang sama.');
        }
    }
}
