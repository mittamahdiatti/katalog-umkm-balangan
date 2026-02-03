<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleManager
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $userRole = Auth::user()->role;

      
        if ($userRole === 'superadmin') {
            return $next($request);
        }

        
        if ($userRole !== $role) {
           
            if ($userRole === 'pengelola') {
                return redirect('/admin/dashboard');
            }
        
            return redirect('/dashboard');
        }

        return $next($request);
    }
}