<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Display API Secret
    |--------------------------------------------------------------------------
    |
    | Shared secret (string) yang harus dikirim sebagai header
    | `X-Display-Secret` oleh layar depan untuk endpoint API yang bersifat
    | menulis (/api/reload, /api/reset-reload). Biarkan kosong untuk
    | menonaktifkan pemeriksaan.
    |
    | CATATAN: nilai ini ikut termuat pada halaman display sehingga mudah
    | dibaca siapa saja yang bisa membuka halaman tersebut. Fungsinya hanya
    | mencegah akses otomatis dari bot/pengguna yang tidak mengetahui
    | halaman display, bukan sebagai pengganti autentikasi.
    |
    */

    'api_secret' => env('DISPLAY_API_SECRET', ''),
];
