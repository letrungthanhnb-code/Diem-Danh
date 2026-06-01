<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class TeacherLogin
{
    public function handle(Request $request, Closure $next) {
        if (!Session::has('teacher_id') && !Session::has('admin_id')) {
            return redirect()->route('teacher.login')->with('error', 'Giảng viên vui lòng đăng nhập!');
        }
        return $next($request);
    }
}
