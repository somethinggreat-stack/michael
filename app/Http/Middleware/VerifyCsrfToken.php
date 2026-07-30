<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Authorize.Net posts here server-to-server and has no session, so it
        // cannot present a CSRF token. Authenticity is proven instead by the
        // X-ANET-Signature HMAC, which the controller verifies on every call.
        'authorize-net/webhook',
    ];
}
