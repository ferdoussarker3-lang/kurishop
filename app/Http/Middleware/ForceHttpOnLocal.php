<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ForceHttpOnLocal
{
    /**
     * লোকাল এনভায়রনমেন্টে HTTPS রিকোয়েস্টকে HTTP তে রিডাইরেক্ট করে।
     */
    public function handle(Request $request, Closure $next)
    {
        if (app()->environment('local') && $request->isSecure()) {
            $httpUrl = 'http://'.$request->getHttpHost().$request->getRequestUri();
            return redirect()->to($httpUrl, 301);
        }

        return $next($request);
    }
}
