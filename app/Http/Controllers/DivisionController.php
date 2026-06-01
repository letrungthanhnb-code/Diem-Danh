<?php
namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\Admin;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\Student_Class;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class DivisionController extends Controller
{
    public function index()
    {
        $divisions = Division::with(['admin', 'teacher', 'subject', 'student_class'])->get();
        return view('divisions.index', compact('divisions'));
    }

    public function create()
    {
        $admins = Admin::all();
        $teachers = Teacher::all();
        $subjects = Subject::all();
        $student_classes = Student_Class::all();
        return view('divisions.create', compact('admins', 'teachers', 'subjects', 'student_classes'));
    }

    // HÀM STORE TỰ ĐỘNG TÍNH TOÁN BUỔI HỌC
    public function store(Request $request)
    {
        // 1. Lưu thông tin Phân công chính
        $division = Division::create([
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'admin_id' => $request->admin_id,
            'teacher_id' => $request->teacher_id,
            'subject_id' => $request->subject_id,
            'student_class_id' => $request->student_class_id
        ]);

        // 2. LOGIC TỰ ĐỘNG TẠO CHI TIẾT BUỔI HỌC (DivisionDetails)
        if ($request->has('days')) {
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);

            // Lấy danh sách các thứ được chọn (ví dụ: [1, 3, 5] cho Thứ 2, 4, 6)
            $selectedDays = $request->days;

            // Tạo chuỗi ngày từ Start đến End
            $period = CarbonPeriod::create($startDate, $endDate);

            foreach ($period as $date) {
                // Carbon quy ước: 0 = Sunday, 1 = Monday, ..., 6 = Saturday
                // Kiểm tra nếu thứ của ngày hiện tại nằm trong danh sách chọn
                if (in_array($date->dayOfWeek, $selectedDays)) {
                    DB::table('division_details')->insert([
                        'division_id' => $division->id,
                        'division_date' => $date->format('Y-m-d'),
                        'day_of_week' => $this->convertDayToVietnamese($date->dayOfWeek),
                    ]);
                }
            }
        }

        return redirect()->route('divisions.index')->with('success', 'Tạo phân công và lịch trình tự động thành công!');
    }

    // Hàm hỗ trợ chuyển đổi thứ sang Tiếng Việt
    private function convertDayToVietnamese($dayNum)
    {
        $days = [
            0 => 'Chủ Nhật',
            1 => 'Thứ 2',
            2 => 'Thứ 3',
            3 => 'Thứ 4',
            4 => 'Thứ 5',
            5 => 'Thứ 6',
            6 => 'Thứ 7',
        ];
        return $days[$dayNum] ?? 'N/A';
    }

    public function edit($id)
    {
        $division = Division::findOrFail($id);
        $admins = Admin::all();
        $teachers = Teacher::all();
        $subjects = Subject::all();
        $student_classes = Student_Class::all();
        return view('divisions.edit', compact('division', 'admins', 'teachers', 'subjects', 'student_classes'));
    }

    public function update(Request $request, $id)
    {
        $division = Division::findOrFail($id);
        $division->update([
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'admin_id' => $request->admin_id,
            'teacher_id' => $request->teacher_id,
            'subject_id' => $request->subject_id,
            'student_class_id' => $request->student_class_id
        ]);

        return redirect()->route('divisions.index');
    }

    public function destroy($id)
    {
        $division = Division::findOrFail($id);
        $division->delete();
        return redirect()->route('divisions.index');
    }
}
