<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class TeacherAuthController extends Controller
{
    public function showLogin()
    {
        return view('teachers.login');
    }

    public function login(Request $request)
    {
        $teacher = DB::table('teachers')->where('email', $request->email)->first();

        if ($teacher && Hash::check($request->password, $teacher->password)) {
            Session::put('teacher_id', $teacher->id);
            Session::put('teacher_name', $teacher->name);
            return redirect()->route('teachers.dashboard');
        }

        return back()->with('error', 'Email hoặc mật khẩu giảng viên không đúng!');
    }

    public function showDashboard()
    {
        $teacherId = session('teacher_id');

        if (!$teacherId) {
            return redirect()->route('teacher.login')->with('error', 'Vui lòng đăng nhập!');
        }

        // Lấy thông tin hồ sơ cá nhân giảng viên kết hợp Chuyên ngành (majors)
        $teacherProfile = DB::table('teachers')
            ->leftJoin('majors', 'teachers.major_id', '=', 'majors.id')
            ->where('teachers.id', $teacherId)
            ->select(
                'teachers.name',
                'teachers.email',
                'teachers.phone_number',
                'majors.name as major_name'
            )
            ->first();

        // Lấy danh sách lớp và môn học được phân công giảng dạy
        $assignments = DB::table('divisions')
            ->join('student_classes', 'divisions.student_class_id', '=', 'student_classes.id')
            ->join('subjects', 'divisions.subject_id', '=', 'subjects.id')
            ->where('divisions.teacher_id', $teacherId)
            ->select(
                'divisions.id as division_id',
                'divisions.subject_id',
                'divisions.student_class_id',
                'student_classes.name as class_name',
                'subjects.name as subject_name',
                'divisions.start_time',
                'divisions.end_time'
            )
            ->get();

        // Truyền cả assignments và teacherProfile ra view giao diện
        return view('layouts.teacher', compact('assignments', 'teacherProfile'));
    }

    // 1. AJAX: Lấy danh sách các buổi học (Attendances) dựa trên môn học và lớp học được chọn
    public function getSessions(Request $request)
    {
        $sessions = DB::table('attendances')
            ->where('subject_id', $request->subject_id)
            ->where('student_class_id', $request->class_id)
            ->select('id', 'attendance_date', 'start_time', 'end_time')
            ->orderBy('attendance_date', 'desc') // Buổi mới nhất lên đầu
            ->get();

        return response()->json($sessions);
    }

    // 2. AJAX: Lấy danh sách sinh viên kèm trạng thái chi tiết của một buổi học cụ thể
    public function getAttendanceDetails($attendanceId)
    {
        $details = DB::table('attendance_details')
            ->join('students', 'attendance_details.student_id', '=', 'students.id')
            ->where('attendance_id', $attendanceId)
            ->select(
                'students.name as student_name',
                'attendance_details.student_id',
                'attendance_details.status',
                'attendance_details.note'
            )
            ->get();

        return response()->json($details);
    }

    // 3. AJAX BỔ SUNG: Lấy toàn bộ lịch sử điểm danh của lớp thuộc môn học để tính % chuyên cần bằng JS
    public function getSessionsStats(Request $request)
    {
        $subjectId = $request->query('subject_id');
        $classId = $request->query('class_id');

        $stats = DB::table('attendance_details')
            ->join('attendances', 'attendance_details.attendance_id', '=', 'attendances.id')
            ->where('attendances.subject_id', $subjectId)
            ->where('attendances.student_class_id', $classId)
            ->select(
                'attendance_details.attendance_id',
                'attendance_details.student_id',
                'attendance_details.status'
            )
            ->get();

        return response()->json($stats);
    }

    // 4. AJAX: Lưu dữ liệu điểm danh khi giảng viên bấm submit form
    public function saveAttendance(Request $request)
    {
        try {
            $attendanceId = $request->attendance_id;
            $studentsData = $request->students;

            if (empty($studentsData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không nhận được dữ liệu trạng thái của sinh viên!'
                ]);
            }

            foreach ($studentsData as $studentId => $data) {
                DB::table('attendance_details')
                    ->updateOrInsert(
                        [
                            'attendance_id' => $attendanceId,
                            'student_id' => $studentId
                        ],
                        [
                            'status' => $data['status'],
                            'note' => $data['note'] ?? ''
                        ]
                    );
            }

            return response()->json(['success' => true, 'message' => 'Lưu điểm danh thành công!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // Hàm cũ lấy sinh viên theo lớp (giữ lại nếu có tính năng khác dùng tới)
    public function getStudentsByClass($classId)
    {
        $students = DB::table('students')
            ->where('student_class_id', $classId)
            ->select('id', 'name', 'email')
            ->get();

        return response()->json($students);
    }

    public function logout()
    {
        Session::forget(['teacher_id', 'teacher_name']);
        return redirect()->route('teacher.login');
    }
}
