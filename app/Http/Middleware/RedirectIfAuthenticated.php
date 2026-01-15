<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{

    public function handle($request, Closure $next)
    {


       

        if (Auth::guard('student')->check()) {
            return redirect(RouteServiceProvider::STUDENT);
        }
        elseif (Auth::guard('teacher')->check()) {
            return redirect(RouteServiceProvider::TEACHER);
        }
        elseif(Auth::guard('parent')->check()) {
            return redirect(RouteServiceProvider::PARENT);
        }
        else {
            return redirect(RouteServiceProvider::HOME);
        }

        return $next($request);
    }
}



  /*   $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                return redirect(RouteServiceProvider::HOME);
            }
        }*/