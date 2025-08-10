<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo(Request $request): ?string
    {
        // Periksa apakah request tidak mengharapkan response JSON.
        // Jika ya, arahkan ke halaman login.
        // Jika tidak (untuk API), kembalikan null agar response 401 Unauthenticated dikirim.
        if (! $request->expectsJson()) {
            // Pastikan kita mengarahkan ke rute dengan nama 'login'
            // yang sudah kita definisikan di routes/web.php
            return route('login');
        }

        return null;
    }
}
