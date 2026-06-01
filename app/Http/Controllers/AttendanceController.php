<?php
namespace App\Http\Controllers;

use App\Models\attendance;
use App\Models\attendance_detail;
use App\Models\student;
use App\Models\teacher;
use App\Models\subject;
use App\Models\student_class;
use App\Models\division_detail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    /**
     * BƯỚC 1: INDEX - Hiển thị danh sách toàn bộ LỚP HỌC (Mặc định)
     */
    public function index(Request $request)
    {
        // Tự động quét lịch học để tạo buổi mới từ division_details
        $this->syncFromSchedule();

        // Hiển thị danh sách các LỚP HỌC kèm số môn học có lịch
        $classes = student_class::withCount(['attendance as attendance_count' => function ($query) {
            $query->select(DB::raw('count(distinct(subject_id))'));
        }])->get();

        return view('attendances.index', compact('classes'));
    }

    /**
     * BƯỚC 2: Hiển thị danh sách các MÔN HỌC thuộc Lớp được chọn
     */
    public function showSubjects($class_id)
    {
        $this->syncFromSchedule();

        $selectedClass = student_class::findOrFail($class_id);

        // FIX LỖI: Lấy danh sách ID môn học của lớp này từ bảng attendances trước để tránh lỗi relationship
        $subjectIds = attendance::where('student_class_id', $class_id)
            ->pluck('subject_id')
            ->unique();

        // Truy vấn thông tin các môn học dựa trên danh sách ID vừa tìm được
        $subjects = subject::whereIn('id', $subjectIds)->get();

        return view('attendances.index', compact('selectedClass', 'subjects'));
    }

    /**
     * BƯỚC 3: Hiển thị danh sách các BUỔI HỌC chi tiết của đúng Môn học + Lớp học đó
     */
    public function showSessions($class_id, $subject_id)
    {
        $selectedClass = student_class::findOrFail($class_id);
        $selectedSubject = subject::findOrFail($subject_id);

        // Lấy toàn bộ danh sách các buổi điểm danh thuộc đúng lớp và đúng môn này
        $attendances = attendance::with(['teacher', 'subject'])
            ->where('student_class_id', $class_id)
            ->where('subject_id', $subject_id)
            ->orderBy('attendance_date', 'desc')
            ->get();

        return view('attendances.index', compact('selectedClass', 'selectedSubject', 'attendances'));
    }

    /**
     * STORE: Tạo buổi dạy bù/thủ công
     */
    public function store(Request $request)
    {
        // Validate dữ liệu để tránh lỗi DB
        $request->validate([
            'attendance_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'student_class_id' => 'required',
            'subject_id' => 'required'
        ]);

        $attendance = DB::transaction(function () use ($request) {
            $newAttendance = attendance::create([
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'attendance_date' => $request->attendance_date,
                'teacher_id' => $request->teacher_id,
                'subject_id' => $request->subject_id,
                'student_class_id' => $request->student_class_id,
                'admin_id' => auth()->id() ?? 1
            ]);

            // Tự động thêm toàn bộ sinh viên trong lớp vào danh sách với trạng thái mặc định "Chưa điểm danh"
            $students = student::where('student_class_id', $request->student_class_id)->get();
            foreach ($students as $student) {
                attendance_detail::create([
                    'attendance_id' => $newAttendance->id,
                    'student_id' => $student->id,
                    'status' => 'Not Checked', // Đã chuyển sang mặc định Chưa điểm danh
                    'note' => ''
                ]);
            }
            return $newAttendance;
        });

        // Điều hướng về đúng danh sách buổi học của Môn đó thuộc Lớp đó
        return redirect()->route('attendances.sessions', [
            'class_id' => $attendance->student_class_id,
            'subject_id' => $attendance->subject_id
        ])->with('success', 'Đã thêm buổi dạy bù thành công!');
    }

    /**
     * UPDATE: Cập nhật thông tin buổi học
     */
    public function update(Request $request, $id)
    {
        $attendance = attendance::findOrFail($id);
        $attendance->update($request->all());

        // Điều hướng về đúng danh sách buổi học của Môn đó thuộc Lớp đó
        return redirect()->route('attendances.sessions', [
            'class_id' => $attendance->student_class_id,
            'subject_id' => $attendance->subject_id
        ])->with('success', 'Cập nhật thông tin buổi học thành công!');
    }

    /**
     * DESTROY: Xóa buổi học và các chi tiết điểm danh liên quan
     */
    public function destroy($id)
    {
        $attendance = attendance::findOrFail($id);
        $class_id = $attendance->student_class_id;
        $subject_id = $attendance->subject_id;

        DB::transaction(function () use ($attendance) {
            // Xóa chi tiết điểm danh trước để tránh lỗi ràng buộc khóa ngoại
            attendance_detail::where('attendance_id', $attendance->id)->delete();
            $attendance->delete();
        });

        // Điều hướng về đúng danh sách buổi học của Môn đó thuộc Lớp đó sau khi xóa
        return redirect()->route('attendances.sessions', [
            'class_id' => $class_id,
            'subject_id' => $subject_id
        ])->with('success', 'Đã xóa buổi học!');
    }

    /**
     * HÀM TỰ ĐỘNG ĐỒNG BỘ: Chuyển dữ liệu từ Lịch học (division_details) sang Buổi điểm danh
     */
    private function syncFromSchedule()
    {
        // Lấy lịch học kèm thông tin phân công
        $sessions = division_detail::with('division')->get();

        foreach ($sessions as $session) {
            // Kiểm tra xem buổi học này đã được tạo trong bảng attendances chưa
            $exists = attendance::where('division_detail_id', $session->id)->exists();

            // Nếu chưa có và thông tin phân công (division) hợp lệ
            if (!$exists && $session->division) {

                // QUAN TRỌNG: Kiểm tra ngày học không được để trống
                if (empty($session->division_date)) {
                    continue; // Bỏ qua buổi này nếu thiếu ngày để tránh sập app
                }

                DB::transaction(function () use ($session) {
                    $attendance = attendance::create([
                        'division_detail_id' => $session->id,
                        'student_class_id' => $session->division->student_class_id,
                        'subject_id' => $session->division->subject_id,
                        'teacher_id' => $session->division->teacher_id,
                        'attendance_date' => $session->division_date,
                        'start_time' => $session->division->start_time,
                        'end_time' => $session->division->end_time,
                        'admin_id' => auth()->id() ?? 1
                    ]);

                    // Đổ danh sách sinh viên vào buổi học mới tạo với trạng thái mặc định "Chưa điểm danh"
                    $students = student::where('student_class_id', $session->division->student_class_id)->get();
                    foreach ($students as $student) {
                        attendance_detail::create([
                            'attendance_id' => $attendance->id,
                            'student_id' => $student->id,
                            'status' => 'Not Checked', // Đã chuyển sang mặc định Chưa điểm danh
                            'note' => ''
                        ]);
                    }
                });
            }
        }
    }

    // Giao diện tạo thủ công
    public function create()
    {
        $teachers = teacher::all();
        $subjects = subject::all();
        $student_classes = student_class::all();
        return view('attendances.create', compact('teachers', 'subjects', 'student_classes'));
    }

    public function edit($id)
    {
        $attendance = attendance::findOrFail($id);
        $teachers = teacher::all();
        $subjects = subject::all();
        $student_classes = student_class::all();
        return view('attendances.edit', compact('attendance', 'teachers', 'subjects', 'student_classes'));
    }
}
