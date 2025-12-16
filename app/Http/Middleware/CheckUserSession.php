<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckUserSession
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user(); // tương đương auth()->user()

        // Nếu chưa đăng nhập hoặc không có user_login hợp lệ => redirect
        $userLogin = optional($user)->user_login;

        if (! is_string($userLogin) || trim($userLogin) === '') {
            return redirect('/'); // hoặc route('login') nếu có route named login
        }

        return $next($request);
    }
}
