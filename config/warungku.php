<?php

return [

    /*
    | Izinkan halaman pendaftaran akun toko.
    | WarungKu bersifat single-tenant (satu warung). Setelah akun toko dibuat,
    | set WARUNGKU_ALLOW_REGISTRATION=false di .env untuk menutup pendaftaran.
    */
    'allow_registration' => env('WARUNGKU_ALLOW_REGISTRATION', true),

];
