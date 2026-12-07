<?php


namespace App\Http\Middleware;


use Closure;
use Illuminate\Http\Request;
use index;
use Symfony\Component\HttpFoundation\Response;


class CheckIsLogin
{
    /**
Handle an incoming request.
     *
@param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
		    return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
		}

        return $next($request);
    }
}
