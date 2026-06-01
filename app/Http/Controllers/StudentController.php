<?php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Student_Class;
use App\Models\Division;

// Thêm Model này để lấy dữ liệu môn học
use Illuminate\Http\Request;
use Carbon\Carbon;

class StudentController extends Controller
{
    /**
     * TRANG DASHBOARD DÀNH CHO SINH VIÊN
     * Hiển thị tất cả môn học thuộc lớp của sinh viên đó
     */
    public function dashboard()
    {
        // 1. Lấy student_id từ session sau khi đăng nhập
        $studentId = session('student_id');

        // 2. Tìm thông tin sinh viên (ví dụ: Trung Đức)
        $student = Student::find($studentId);

        if (!$student) {
            return redirect()->route('student.login')->with('error', 'Vui lòng đăng nhập!');
        }

        // 3. LẤY TẤT CẢ PHÂN CÔNG (DIVISION) THUỘC LỚP CỦA SINH VIÊN (D01)
        // Dùng Division giúp hiện đủ Linux, C#, Java... miễn là cùng student_class_id
        $subjects = Division::with(['subject', 'teacher'])
            ->where('student_class_id', $student->student_class_id)
            ->get()
            ->map(function ($division) {
                // Map dữ liệu để khớp 100% với các biến $subject->... trong file Blade của bạn
                return (object)[
                    'subject_name' => $division->subject->name ?? 'N/A',
                    'teacher_name' => $division->teacher->name ?? 'N/A',
                    'start_time' => $division->start_time ? Carbon::parse($division->start_time)->format('H:i') : '00:00',
                    'end_time' => $division->end_time ? Carbon::parse($division->end_time)->format('H:i') : '00:00',
                    'start_date' => $division->start_date ? Carbon::parse($division->start_date)->format('d/m/Y') : 'N/A',
                    'end_date' => $division->end_date ? Carbon::parse($division->end_date)->format('d/m/Y') : 'N/A',
                ];
            });

        return view('students.dashboard', compact('subjects'));
    }

    // --- CÁC HÀM CRUD QUẢN TRỊ VIÊN CỦA BẠN GIỮ NGUYÊN ---

    // 4. READ (Danh sách sinh viên cho Admin)
    public function index()
    {
        $students = Student::with('student_class')->get();
        return view('students.index', compact('students'));
    }

    // 3. CREATE (form)
    public function create()
    {
        $student_classes = Student_Class::all();
        return view('students.create', compact('student_classes'));
    }

    // 3. CREATE (lưu dữ liệu)
    public function store(Request $request)
    {
        Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'phone_number' => $request->phone_number,
            'gender' => $request->gender,
            'address' => $request->address,
            'parent_phone' => $request->parent_phone,
            'birthday' => $request->birthday,
            'student_class_id' => $request->student_class_id
        ]);

        return redirect()->route('students.index');
    }

    // 5. UPDATE (form sửa)
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $student_classes = Student_Class::all();

        return view('students.edit', compact('student', 'student_classes'));
    }

    // 5. UPDATE (lưu sửa)
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password ? bcrypt($request->password) : $student->password,
            'phone_number' => $request->phone_number,
            'gender' => $request->gender,
            'address' => $request->address,
            'parent_phone' => $request->parent_phone,
            'birthday' => $request->birthday,
            'student_class_id' => $request->student_class_id
        ]);

        return redirect()->route('students.index');
    }

    // 6. DELETE
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index');
    }
}
