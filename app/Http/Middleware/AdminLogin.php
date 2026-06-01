<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Kiểm tra xem Session đăng nhập của Admin có tồn tại hay không
        if (!session()->has('admin_name')) {
            // Nếu chưa đăng nhập, lập tức đá về trang login kèm thông báo lỗi
            return redirect()->route('admin.login')->with('error', 'Bạn phải đăng nhập tài khoản Admin trước!');
        }

        return $next($request);
    }
}
