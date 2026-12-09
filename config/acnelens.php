<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Backend Python
    |--------------------------------------------------------------------------
    |
    | Alamat backend Python (FastAPI/Flask) yang menyediakan POST /predict.
    | Hanya dibaca di server. Biarkan kosong untuk menjalankan aplikasi dalam
    | mode demo (hasil acak). NEXT_PUBLIC_API_URL adalah nama lama dari versi
    | Next.js dan masih dibaca sebagai cadangan.
    |
    */

    'backend_api_url' => env('BACKEND_API_URL') ?: env('NEXT_PUBLIC_API_URL') ?: '',

];
