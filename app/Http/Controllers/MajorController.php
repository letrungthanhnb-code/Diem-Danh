<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MajorController extends Controller
{
    // Danh sách
    public function index()
    {
        $majors = DB::table('majors')->orderBy('id', 'desc')->get();
        return view('majors.index', compact('majors'));
    }

    // Form thêm
    public function create()
    {
        return view('majors.create');
    }

    // Lưu
    public function store(Request $request)
    {
        DB::table('majors')->insert([
            'name' => $request->name
        ]);

        return redirect()->route('majors.index')
            ->with('success', 'Thêm thành công');
    }

    // Form sửa
    public function edit($id)
    {
        $major = DB::table('majors')->where('id', $id)->first();
        return view('majors.edit', compact('major'));
    }

    // Cập nhật
    public function update(Request $request, $id)
    {
        DB::table('majors')
            ->where('id', $id)
            ->update([
                'name' => $request->name
            ]);

        return redirect()->route('majors.index')
            ->with('success', 'Cập nhật thành công');
    }

    // Xóa
    public function destroy($id)
    {
        DB::table('majors')->where('id', $id)->delete();

        return redirect()->route('majors.index')
            ->with('success', 'Xóa thành công');
    }
}
