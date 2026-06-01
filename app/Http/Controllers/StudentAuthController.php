<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class StudentAuthController extends Controller
{
    public function showLogin()
    {
        // Trả về view login của bạn
        return view('students.login');
    }

    public function login(Request $request)
    {
        $student = DB::table('students')
            ->where('email', $request->email)
            ->first();

        if ($student && Hash::check($request->password, $student->password)) {
            Session::put('student_id', $student->id);
            Session::put('student_name', $student->name);
            // Lưu class_id vào session để dùng ở trang dashboard
            Session::put('student_class_id', $student->student_class_id);

            return redirect()->route('students.dashboard');
        }

        return back()->with('error', 'Email hoặc mật khẩu không chính xác!');
    }

    public function showDashboard()
    {
        $studentId = Session::get('student_id');

        // 1. Truy vấn thông tin chi tiết sinh viên kết hợp với tên lớp học (Bỏ qua password)
        $studentProfile = DB::table('students')
            ->leftJoin('student_classes', 'students.student_class_id', '=', 'student_classes.id')
            ->where('students.id', $studentId)
            ->select(
                'students.name',
                'students.email',
                'students.phone_number',
                'students.gender',
                'students.address',
                'students.birthday',
                'student_classes.name as class_name'
            )
            ->first();

        // Nếu không tồn tại sinh viên thì bắt quay lại trang login
        if (!$studentProfile) {
            return redirect()->route('student.login');
        }

        // 2. Lấy danh sách môn học dựa trên lớp học của sinh viên
        $subjects = DB::table('divisions')
            ->join('subjects', 'divisions.subject_id', '=', 'subjects.id')
            ->join('teachers', 'divisions.teacher_id', '=', 'teachers.id')
            ->where('divisions.student_class_id', Session::get('student_class_id'))
            ->select(
                'subjects.id as subject_id',
                'subjects.name as subject_name',
                'teachers.name as teacher_name',
                'divisions.start_time',
                'divisions.end_time',
                'divisions.start_date',
                'divisions.end_date'
            )
            ->get();

        // 3. Với mỗi môn học, tiến hành lấy thêm lịch sử điểm danh chi tiết
        $subjects = $subjects->map(function ($item) use ($studentId) {
            $item->attendance_history = DB::table('attendances')
                ->leftJoin('attendance_details', function ($join) use ($studentId) {
                    $join->on('attendances.id', '=', 'attendance_details.attendance_id')
                        ->where('attendance_details.student_id', '=', $studentId);
                })
                ->where('attendances.subject_id', $item->subject_id)
                ->where('attendances.student_class_id', Session::get('student_class_id'))
                ->select('attendances.attendance_date', 'attendance_details.status')
                ->orderBy('attendances.attendance_date', 'desc')
                ->get();

            // Định dạng giờ giấc và ngày tháng bằng Carbon
            $item->start_time = Carbon::parse($item->start_time)->format('H:i');
            $item->end_time = Carbon::parse($item->end_time)->format('H:i');
            $item->start_date = Carbon::parse($item->start_date)->format('d/m/Y');
            $item->end_date = Carbon::parse($item->end_date)->format('d/m/Y');

            return $item;
        });

        // 4. Truyền thêm biến $studentProfile sang View
        return view('layouts.student', compact('subjects', 'studentProfile'));
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('student.login')->with('success', 'Đã đăng xuất!');
    }
}
