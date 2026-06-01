<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class StudentLogin
{
    public function handle(Request $request, Closure $next)
    {
        // Nếu chưa có session student_id thì đá về trang login
        if (!Session::has('student_id')) {
            return redirect()->route('student.login')->with('error', 'Vui lòng đăng nhập!');
        }
        return $next($request);
    }
}
