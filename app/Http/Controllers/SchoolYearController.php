<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SchoolYearController extends Controller
{
    // Danh sách
    public function index()
    {
        $school_years = DB::table('school_years')->orderBy('id', 'desc')->get();
        return view('school_years.index', compact('school_years'));
    }

    // Form thêm
    public function create()
    {
        return view('school_years.create');
    }

    // Lưu
    public function store(Request $request)
    {
        DB::table('school_years')->insert([
            'name' => $request->name,
            'start_year' => $request->start_year,
            'end_year' => $request->end_year
        ]);

        return redirect()->route('school_years.index')
            ->with('success', 'Thêm thành công');
    }

    // Form sửa
    public function edit($id)
    {
        $school_year = DB::table('school_years')->where('id', $id)->first();
        return view('school_years.edit', compact('school_year'));
    }

    // Cập nhật
    public function update(Request $request, $id)
    {
        DB::table('school_years')
            ->where('id', $id)
            ->update([
                'name' => $request->name,
                'start_year' => $request->start_year,
                'end_year' => $request->end_year
            ]);

        return redirect()->route('school_years.index')
            ->with('success', 'Cập nhật thành công');
    }

    // Xóa
    public function destroy($id)
    {
        DB::table('school_years')->where('id', $id)->delete();

        return redirect()->route('school_years.index')
            ->with('success', 'Xóa thành công');
    }
}
