<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $izinKodu): Response
    {
        if (!auth()->check()) {
            abort(403, 'Giriş yapmanız gerekiyor.');
        }

        if (!auth()->user()->izniVarMi($izinKodu)) {
            abort(403, 'Bu işlemi yapmaya yetkiniz yok.');
        }

        return $next($request);
    }
}