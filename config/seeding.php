<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Seeder
    |--------------------------------------------------------------------------
    |
    | Password akun awal dibaca dari file .env agar tidak tertulis di kode.
    |
    */

    'admin_password' => env('SEED_ADMIN_PASSWORD'),
    'editor_password' => env('SEED_EDITOR_PASSWORD'),

];
