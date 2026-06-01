<?php

namespace App\Http\Controllers;

use App\Models\Student_Class;
use App\Models\Major;
use App\Models\School_Year;
use Illuminate\Http\Request;

class StudentClassController extends Controller
{
    // 4. READ
    public function index()
    {
        $student_classes = Student_Class::with(['major','school_year'])->get();
        return view('student_classes.index', compact('student_classes'));
    }

    // 3. CREATE (form)
    public function create()
    {
        $majors = Major::all();
        $school_years = School_Year::all();
        return view('student_classes.create', compact('majors', 'school_years'));
    }

    // 3. CREATE (lưu dữ liệu)
    public function store(Request $request)
    {
        Student_Class::create([
            'name' => $request->name,
            'major_id' => $request->major_id,
            'school_year_id' => $request->school_year_id
        ]);

        return redirect()->route('student_classes.index');
    }

    // 5. UPDATE (form sửa)
    public function edit($id)
    {
        $student_class = Student_Class::findOrFail($id);
        $majors = Major::all();
        $school_years = School_Year::all();

        return view('student_classes.edit', compact('student_class','majors','school_years'));
    }

    // 5. UPDATE (lưu sửa)
    public function update(Request $request, $id)
    {
        $student_class = Student_Class::findOrFail($id);

        $student_class->update([
            'name' => $request->name,
            'major_id' => $request->major_id,
            'school_year_id' => $request->school_year_id
        ]);

        return redirect()->route('student_classes.index');
    }

    // 6. DELETE
    public function destroy($id)
    {
        $student_class = Student_Class::findOrFail($id);
        $student_class->delete();

        return redirect()->route('student_classes.index');
    }
}

