<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Major;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    // 4. READ
    public function index()
    {
        $subjects = Subject::with('major')->get();
        return view('subjects.index', compact('subjects'));
    }

    // 3. CREATE (form)
    public function create()
    {
        $majors = Major::all();
        return view('subjects.create', compact('majors'));
    }

    // 3. CREATE (lưu dữ liệu)
    public function store(Request $request)
    {
        Subject::create([
            'name' => $request->name,
            'duration' => $request->duration,
            'major_id' => $request->major_id
        ]);

        return redirect()->route('subjects.index');
    }

    // 5. UPDATE (form sửa)
    public function edit($id)
    {
        $subject = Subject::findOrFail($id);
        $majors = Major::all();

        return view('subjects.edit', compact('subject','majors'));
    }

    // 5. UPDATE (lưu sửa)
    public function update(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);

        $subject->update([
            'name' => $request->name,
            'duration' => $request->duration,
            'major_id' => $request->major_id
        ]);

        return redirect()->route('subjects.index');
    }

    // 6. DELETE
    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();

        return redirect()->route('subjects.index');
    }
}

