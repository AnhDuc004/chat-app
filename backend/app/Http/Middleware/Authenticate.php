<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // Đối với API, luôn trả về null để Laravel trả về JSON error thay vì redirect
        if ($request->is('api/*')) {
            return null;
        }
        
        return $request->expectsJson() ? null : null;
    }
}