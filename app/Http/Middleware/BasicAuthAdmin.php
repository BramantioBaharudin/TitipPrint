<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BasicAuthAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $expectedUsername = 'admintp';
        $expectedPassword = 'printlancar';

        $username = $request->getUser();
        $password = $request->getPassword();

        if ($username === $expectedUsername && $password === $expectedPassword) {
            return $next($request);
        }

        return response('Unauthorized. Silakan login sebagai Admin.', 401, ['WWW-Authenticate' => 'Basic realm="Admin Area"']);
    }
}
