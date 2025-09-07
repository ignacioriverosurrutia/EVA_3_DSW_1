<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * For API routes we don't want to redirect to a named route like 'login'.
     * Returning null causes Laravel to emit a 401 JSON response instead.
     */
    protected function redirectTo($request): ?string
    {
        return null;
    }
}

