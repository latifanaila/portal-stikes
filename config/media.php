<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Disk Penyimpanan Media
    |--------------------------------------------------------------------------
    |
    | Semua gambar yang diunggah disimpan melalui Storage facade pada disk
    | yang ditentukan di sini. Ubah nilai MEDIA_DISK pada .env untuk
    | memindahkan penyimpanan ke Supabase Storage atau disk lain.
    |
    */

    'media_disk' => env('MEDIA_DISK', 'public'),

];
