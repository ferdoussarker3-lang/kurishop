<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    /**
     * নিরাপত্তা হেডার যোগ করুন সব রেসপন্সে
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // ✅ Prevent clickjacking attacks
        $response->header('X-Frame-Options', 'SAMEORIGIN');

        // ✅ Prevent MIME type sniffing
        $response->header('X-Content-Type-Options', 'nosniff');

        // ✅ Enable XSS protection
        $response->header('X-XSS-Protection', '1; mode=block');

        // ✅ Force HTTPS (এটি HTTP এ disable রাখছি, HTTPS তে enable করুন)
        if (config('app.env') === 'production') {
            $response->header('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // ✅ Content Security Policy - কঠোর কিন্তু কার্যকর
        $response->header(
            'Content-Security-Policy',
            "default-src 'self'; " .
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' cdn.jsdelivr.net cdnjs.cloudflare.com code.jquery.com www.googletagmanager.com www.google-analytics.com www.gstatic.com connect.facebook.net unpkg.com *.facebook.com *.facebook.net *.google-analytics.com; " .
            "style-src 'self' 'unsafe-inline' cdn.jsdelivr.net cdnjs.cloudflare.com fonts.googleapis.com fonts.bunny.net *.gstatic.com; " .
            "font-src 'self' data: fonts.gstatic.com cdnjs.cloudflare.com fonts.googleapis.com fonts.bunny.net *.gstatic.com *.googleapis.com cdn.jsdelivr.net; " .
            "img-src 'self' data: https: blob:; " .
            "connect-src 'self' cdn.jsdelivr.net cdnjs.cloudflare.com code.jquery.com www.googletagmanager.com www.google-analytics.com analytics.google.com www.gstatic.com connect.facebook.net *.facebook.com *.facebook.net *.google-analytics.com *.analytics.google.com www.google-analytics.com/g/collect; " .
            "frame-src 'self' www.facebook.com *.facebook.com; " .
            "frame-ancestors 'self';"
        );

        // ✅ Referrer Policy - গোপনীয়তা রক্ষা করুন
        $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');

        // ✅ Permissions Policy (Feature Policy)
        $response->header(
            'Permissions-Policy',
            'geolocation=(), microphone=(), camera=(), payment=()'
        );

        return $response;
    }
}
