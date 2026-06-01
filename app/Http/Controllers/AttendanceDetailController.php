<?php
namespace App\Http\Controllers;

use App\Models\Attendance_Detail;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceDetailController extends Controller
{
    // 4. READ - Lấy dữ liệu gom nhóm theo buổi học để hiển thị và tính toán % chuyên cần
    public function index(Request $request)
    {
        $attendanceId = $request->query('attendance_id');

        // Nạp eagers loading đầy đủ các mối quan hệ cần thiết để tránh lỗi N+1 Query
        $attendances = Attendance::with(['attendance_details.student', 'student_class', 'subject', 'teacher'])->get();

        if ($attendanceId) {
            $current_attendance = Attendance::with([
                'student_class',
                'subject',
                'teacher',
                'attendance_details.student'
            ])->findOrFail($attendanceId);

            // Thu thập ID của các sinh viên nằm trong buổi điểm danh hiện tại
            $studentIds = $current_attendance->attendance_details->pluck('student_id')->unique();

            // Tính toán lịch sử điểm danh của nhóm sinh viên này TRONG RIÊNG MÔN HỌC NÀY
            // để làm căn cứ tính % chuyên cần chính xác ở file Blade công thức (Present + Late*0.5) / Total
            $attendanceStats = Attendance_Detail::whereIn('student_id', $studentIds)
                ->whereHas('attendance', function ($query) use ($current_attendance) {
                    $query->where('subject_id', $current_attendance->subject_id)
                        ->where('student_class_id', $current_attendance->student_class_id);
                })
                ->get()
                ->groupBy('student_id');

            return view('attendance_details.index', compact('attendances', 'current_attendance', 'attendanceStats'));
        }

        return view('attendance_details.index', compact('attendances'));
    }

    // 3. CREATE (form)
    public function create()
    {
        $attendances = Attendance::all();
        $students = Student::all();
        return view('attendance_details.create', compact('attendances', 'students'));
    }

    // 3. CREATE (lưu dữ liệu)
    public function store(Request $request)
    {
        Attendance_Detail::create([
            'note' => $request->note,
            'status' => $request->status ?? 'Not Checked', // Nếu trống, mặc định là Chưa điểm danh
            'attendance_id' => $request->attendance_id,
            'student_id' => $request->student_id
        ]);

        return redirect()->route('attendance_details.index')->with('success', 'Thêm sinh viên thành công!');
    }

    // 5. UPDATE (lưu sửa nhanh trực tiếp từ select box trạng thái)
    public function update(Request $request, $id)
    {
        $attendance_detail = Attendance_Detail::findOrFail($id);
        $attendance_detail->update($request->only(['note', 'status', 'attendance_id', 'student_id']));

        // Điều hướng thông minh: Nếu đang ở màn hình chi tiết buổi nào thì giữ nguyên ở buổi đó, tránh bị nhảy ra ngoài
        if ($request->has('attendance_id') || $attendance_detail->attendance_id) {
            return redirect()->route('attendance_details.index', ['attendance_id' => $attendance_detail->attendance_id])
                ->with('success', 'Cập nhật trạng thái thành công!');
        }

        return redirect()->route('attendance_details.index')->with('success', 'Cập nhật thành công!');
    }

    public function edit($id)
    {
        $attendance_details = Attendance_Detail::findOrFail($id);
        $attendances = Attendance::all();
        $students = Student::all();
        return view('attendance_details.edit', compact('attendance_details', 'attendances', 'students'));
    }

    // 6. DELETE
    public function destroy($id)
    {
        $attendance_detail = Attendance_Detail::findOrFail($id);
        $attendance_id = $attendance_detail->attendance_id;

        $attendance_detail->delete();

        return redirect()->route('attendance_details.index', ['attendance_id' => $attendance_id])
            ->with('success', 'Đã xóa bản ghi!');
    }
}
