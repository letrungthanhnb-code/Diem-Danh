<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. Thống kê số lượng tổng quan
        $totalStudents = DB::table('students')->count();
        $totalTeachers = DB::table('teachers')->count();
        $totalClasses  = DB::table('student_classes')->count();
        $totalSubjects = DB::table('subjects')->count();

        // 2. Thống kê trạng thái điểm danh
        $attendanceStats = DB::table('attendance_details')
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status')
            ->toArray();

        $present = ($attendanceStats['Present'] ?? 0) + ($attendanceStats['Có mặt'] ?? 0);
        $absent  = ($attendanceStats['Absent'] ?? 0) + ($attendanceStats['Vắng'] ?? 0);
        $late    = ($attendanceStats['Late'] ?? 0) + ($attendanceStats['Đi muộn'] ?? 0);
        $totalAttendance = DB::table('attendance_details')->count();

        // 3. Lấy Top 5 lớp học - ĐÃ BỎ HOÀN TOÀN class_name VÀ class_code TRONG GROUP BY
        $classes = DB::table('student_classes')
            ->leftJoin('students', 'student_classes.id', '=', 'students.student_class_id')
            ->select(
                'student_classes.id',
                'student_classes.name as class_name',
                DB::raw("'' as class_code"),
                DB::raw('count(students.id) as students_count')
            )
            ->groupBy('student_classes.id', 'student_classes.name')
            ->orderBy('students_count', 'desc')
            ->take(5)
            ->get();

        return view('admins.dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'totalSubjects',
            'present',
            'absent',
            'late',
            'totalAttendance',
            'classes'
        ));
    }
}
