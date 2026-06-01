<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        return view('admins.login');
    }

    public function login(Request $request)
    {
        $admin = DB::table('admins')
            ->where('email', $request->email)
            ->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            Session::put('admin_id', $admin->id);
            Session::put('admin_name', $admin->name);

            return redirect()->route('admins.index');
        }

        return back()->with('error', 'Sai email hoặc mật khẩu');
    }

    public function logout()
    {
        Session::forget('admin_id');
        Session::forget('admin_name');

        return redirect()->route('admin.login');
    }
}
