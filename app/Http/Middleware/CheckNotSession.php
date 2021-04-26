<?php

namespace App\Http\Middleware;

use Closure;

class CheckNotSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (!isset($_SESSION["token"])or empty($_SESSION["token"])) {
            return $next($request);
            
        }else{
            return redirect("/");
        }
        
    }
}
