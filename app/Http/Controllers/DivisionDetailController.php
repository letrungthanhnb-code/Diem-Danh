<?php
namespace App\Http\Controllers;

use App\Models\Division_Detail; // Đảm bảo tên Model có dấu gạch dưới đúng như bạn dùng
use App\Models\Division;
use App\Models\Attendance;
use Illuminate\Http\Request;

class DivisionDetailController extends Controller
{
    // 1. Hiển thị danh sách chi tiết và điểm danh
    public function index(Request $request)
    {
        // Ưu tiên lấy ID từ URL khi click từ trang danh sách
        $divisionId = $request->get('division_id');

        // Nếu không có ID trên URL, lấy cái mới nhất dựa trên ID (tránh lỗi created_at)
        if (!$divisionId) {
            $latest = Division::orderBy('id', 'desc')->first();
            $divisionId = $latest ? $latest->id : null;
        }

        if (!$divisionId) {
            return redirect()->route('divisions.index')->with('error', 'Chưa có dữ liệu phân công!');
        }

        // Lấy thông tin Phân công chính
        $division = Division::with(['subject', 'student_class', 'teacher'])->findOrFail($divisionId);

        // Lấy các buổi học của đúng Phân công này
        $division_details = Division_Detail::where('division_id', $divisionId)
            ->orderBy('division_date', 'asc')
            ->get();

        // Lấy dữ liệu điểm danh liên quan
        $attendances = Attendance::with(['attendance_details.student'])
            ->where('student_class_id', $division->student_class_id)
            ->where('subject_id', $division->subject_id)
            ->get();

        return view('division_details.index', compact('division', 'division_details', 'attendances'));
    }

    // 2. Hiển thị form tạo mới (Khắc phục lỗi Call to undefined method)
    public function create(Request $request)
    {
        $selected_division_id = $request->get('division_id');
        $divisions = Division::all();
        return view('division_details.create', compact('divisions', 'selected_division_id'));
    }

    // 3. Lưu dữ liệu mới
    public function store(Request $request)
    {
        Division_Detail::create([
            'division_date' => $request->division_date,
            'day_of_week' => $request->day_of_week,
            'division_id' => $request->division_id
        ]);

        return redirect()->route('division_details.index', ['division_id' => $request->division_id])
            ->with('success', 'Thêm buổi học thành công!');
    }

    // 4. Form chỉnh sửa
    public function edit($id)
    {
        $division_details = Division_Detail::findOrFail($id);
        $divisions = Division::all();
        return view('division_details.edit', compact('division_details', 'divisions'));
    }

    // 5. Cập nhật dữ liệu
    public function update(Request $request, $id)
    {
        $division_detail = Division_Detail::findOrFail($id);
        $division_detail->update([
            'division_date' => $request->division_date,
            'day_of_week' => $request->day_of_week,
            'division_id' => $request->division_id
        ]);

        return redirect()->route('division_details.index', ['division_id' => $request->division_id]);
    }

    // 6. Xóa buổi dạy
    public function destroy($id)
    {
        $division_detail = Division_Detail::findOrFail($id);
        $divId = $division_detail->division_id;
        $division_detail->delete();

        return redirect()->route('division_details.index', ['division_id' => $divId]);
    }
}
