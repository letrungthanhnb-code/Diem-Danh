<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // Danh sách
    public function index()
    {
        $admins = DB::table('admins')->orderBy('id', 'desc')->get();
        return view('admins.index', compact('admins'));
    }

    // Form thêm
    public function create()
    {
        return view('admins.create');
    }

    // Lưu
    public function store(Request $request)
    {
        DB::table('admins')->insert([
            'name' => $request->name,
            'password' => bcrypt($request->password),
            'email' => $request->email,
            'phone_number' => $request->phone_number
        ]);

        return redirect()->route('admins.index')
            ->with('success', 'Thêm thành công');
    }

    // Form sửa
    public function edit($id)
    {
        $admin = DB::table('admins')->where('id', $id)->first();
        return view('admins.edit', compact('admin'));
    }

    // Cập nhật
    public function update(Request $request, $id)
    {
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number
        ];

        if ($request->password) {
            $data['password'] = bcrypt($request->password);
        }

        DB::table('admins')
            ->where('id', $id)
            ->update($data);

        return redirect()->route('admins.index')
            ->with('success', 'Cập nhật thành công');
    }

    // Xóa
    public function destroy($id)
    {
        DB::table('admins')->where('id', $id)->delete();

        return redirect()->route('admins.index')
            ->with('success', 'Xóa thành công');
    }
}
