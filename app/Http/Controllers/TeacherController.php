<?php
namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Major;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class TeacherController extends Controller
{
    /**
     * ============================================================
     * PHẦN 1: NGHIỆP VỤ GIẢNG VIÊN (Dành cho giao diện Teacher Mode)
     * ============================================================
     */

    // 1. Hiển thị Dashboard của Giảng viên (Lấy các lớp được phân công)
    public function dashboard()
    {
        $teacherId = Session::get('teacher_id'); // Lấy ID giảng viên từ Session sau khi login

        if (!$teacherId) {
            return redirect()->route('teacher.login')->with('error', 'Vui lòng đăng nhập!');
        }

        // Lấy danh sách môn học và lớp học mà giảng viên này được phân công (từ bảng divisions)
        $assignments = DB::table('divisions')
            ->join('subjects', 'divisions.subject_id', '=', 'subjects.id')
            ->join('student_classes', 'divisions.student_class_id', '=', 'student_classes.id')
            ->where('divisions.teacher_id', $teacherId)
            ->select(
                'divisions.subject_id',
                'divisions.student_class_id',
                'subjects.name as subject_name',
                'student_classes.name as class_name'
            )
            ->get();

        return view('teachers.dashboard', compact('assignments'));
    }

    // 2. Lấy danh sách các buổi học (Attendances) dựa trên môn học và lớp học được chọn
    public function getSessions(Request $request)
    {
        $sessions = DB::table('attendances')
            ->where('subject_id', $request->subject_id)
            ->where('student_class_id', $request->class_id)
            ->select('id', 'attendance_date', 'start_time', 'end_time')
            ->orderBy('attendance_date', 'desc') // Buổi mới nhất hiện lên đầu
            ->get();

        return response()->json($sessions);
    }

    // 3. Lấy danh sách sinh viên và trạng thái điểm danh của một buổi học cụ thể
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

    // 4. Hàm LƯU ĐIỂM DANH (Đã loại bỏ updated_at để fix lỗi Unknown column)
    public function saveAttendance(Request $request)
    {
        try {
            $attendanceId = $request->attendance_id;
            $studentsData = $request->students; // Mảng dữ liệu từ Form gửi lên

            if (empty($studentsData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không nhận được dữ liệu trạng thái của sinh viên!'
                ]);
            }

            foreach ($studentsData as $studentId => $data) {
                // updateOrInsert: Nếu có rồi thì cập nhật, chưa có thì thêm mới
                DB::table('attendance_details')
                    ->updateOrInsert(
                        [
                            'attendance_id' => $attendanceId,
                            'student_id' => $studentId
                        ],
                        [
                            'status' => $data['status'], // 'Present', 'Absent', 'Late'
                            'note' => $data['note'] ?? ''
                            // Đã xóa hoàn toàn updated_at tại đây để khớp với DB không có timestamps của bạn
                        ]
                    );
            }

            return response()->json(['success' => true, 'message' => 'Lưu điểm danh thành công!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * ============================================================
     * PHẦN 2: CÁC HÀM CRUD (Dành cho Quản trị viên quản lý Giảng viên)
     * ============================================================
     */

    public function index()
    {
        $teachers = Teacher::with('major')->get();
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        $majors = Major::all();
        return view('teachers.create', compact('majors'));
    }

    public function store(Request $request)
    {
        Teacher::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password), // Mã hóa mật khẩu
            'phone_number' => $request->phone_number,
            'major_id' => $request->major_id
        ]);

        return redirect()->route('teachers.index')->with('success', 'Thêm giảng viên thành công!');
    }

    public function edit($id)
    {
        $teacher = Teacher::findOrFail($id);
        $majors = Major::all();
        return view('teachers.edit', compact('teacher', 'majors'));
    }

    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'major_id' => $request->major_id
        ]);
        return redirect()->route('teachers.index')->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Xóa giảng viên thành công!');
    }
}
