<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class MerchantAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('uid')) {
            return redirect('/login');
        }
        return $next($request);
    }
}
