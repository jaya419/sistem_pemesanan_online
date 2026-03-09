<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    /**
     * The trusted proxies for this application.
     *
     * @var array<int, string>|string|null
     */
    // GANTI BAGIAN INI:
    // protected $proxies = '*'; 
    
    // JADI INI (Menggunakan '*' agar percaya semua proxy, termasuk Ngrok):
    protected $proxies = '*';

    /**
     * The headers that should be used to detect proxies.
     *
     * @var int
     */
    // GANTI BAGIAN INI:
    // protected $headers = Request::HEADER_X_FORWARDED_ALL;
    
    // JADI INI (Agar kompatibel dengan versi Laravel terbaru):
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB;
}