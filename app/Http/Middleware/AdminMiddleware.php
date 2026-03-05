<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(auth()->user()){     // login or Register ?

             if(auth()->user()->role == 'admin'  || auth()->user()->role == 'SuperAdmin'){   // Admin or SuperAdmin ?
                if($request->route()->getName() == 'dashboard'||$request->route()->getName() == 'login' || $request->route()->getName() == 'register'){  // Not Allowed to go Login & Register Page.
                    return back();
                }

                return $next($request);
            }
            return back();
        }

        return $next($request);
        
    }
}
