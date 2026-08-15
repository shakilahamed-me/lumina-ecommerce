<?php

namespace App\Http\Responses;

use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function toResponse($request)
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->intended(config('fortify.home'));
        }

        $intended = session()->pull('url.intended', '/customer/dashboard');
        $path = parse_url($intended, PHP_URL_PATH) ?? '';
        
        if (str_starts_with($path, '/admin') || $path === '/dashboard') {
            $intended = '/customer/dashboard';
        }

        return redirect()->to($intended);
    }
}
