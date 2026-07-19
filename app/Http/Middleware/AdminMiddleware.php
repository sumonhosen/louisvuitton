<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
    */

    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/panel');
        }

        $user = Auth::guard('admin')->user();
        // dd($user);
        
        if (!$user->is_otp) {
            return redirect('/show/verify'); 
        }

        if (!in_array($user->isRole, ['admin','agent','superadmin'])) {
            Auth::guard('admin')->logout();
            return redirect('/panel');
        }
        return $next($request);
    }

}


