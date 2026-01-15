<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Support\Facades\Request;

class Authenticate extends Middleware
{
   
    protected function redirectTo($request)
    {
        if (!$request->expectsJson()) {

         /*    if ($request->routeIs('student.*')) {
                return route('student.login.form');
            }elseif ($request->routeIs('teacher.*')) {
                return route('teacher.login.form');
            }elseif ($request->routeIs('parent.*')) {
                return route('parent.login.form');
            }
            return route('selection'); */

          if (Request::is(app()->getLocale() . '/student/dashboard')) {
                return route('selection');
            }
            elseif(Request::is(app()->getLocale() . '/teacher/dashboard')) {
                return route('selection');
            }
            elseif(Request::is(app()->getLocale() . '/parent/dashboard')) {
                return route('selection');
            } 
            else {
                return route('selection');
            } 
        }
    }

}
