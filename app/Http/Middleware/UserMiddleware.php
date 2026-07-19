<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Auth;

class UserMiddleware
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
        if (!Auth::guard('web')->check()) {
            return redirect('/');
        }

        $user = Auth::guard('web')->user();

        if ($user->isRole !== 'user') {
            Auth::guard('web')->logout();
            return redirect('/');
        }
        return $next($request);
    }
     
    // public function handle(Request $request, Closure $next)
    // {
        
    //     if(auth()->check() && (auth()->user()->isRole  === 'user')){
    //         $request->session()->regenerateToken();
    //         return $next($request);
    //     }else{
    //         return redirect('/');
    //     }  
    // }
}
