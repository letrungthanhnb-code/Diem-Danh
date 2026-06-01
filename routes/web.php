<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherAuthController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentAuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceDetailController;
use App\Http\Controllers\DivisionDetailController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\StudentClassController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\SchoolYearController;

/*
|--------------------------------------------------------------------------
| 1. GIAO DIỆN ĐĂNG NHẬP (KHÔNG DÙNG MIDDLEWARE BẢO VỆ)
|--------------------------------------------------------------------------
*/
// Login Admin
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::get('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Login Teacher
Route::get('/teacher/login', [TeacherAuthController::class, 'showLogin'])->name('teacher.login');
Route::post('/teacher/login', [TeacherAuthController::class, 'login'])->name('teacher.login.post');
Route::get('/teacher/logout', [TeacherAuthController::class, 'logout'])->name('teacher.logout');

// Login Student
Route::get('/student/login', [StudentAuthController::class, 'showLogin'])->name('student.login');
Route::post('/student/login', [StudentAuthController::class, 'login'])->name('student.login.post');
Route::get('/student/logout', [StudentAuthController::class, 'logout'])->name('student.logout');


/*
|--------------------------------------------------------------------------
| 2. CỤM ROUTE DÀNH CHO ADMIN (ĐÃ ĐƯỢC BỌC TRONG ADMIN.LOGIN CHUẨN)
|--------------------------------------------------------------------------
*/
Route::middleware('admin.login')->group(function () {

    // Trang thống kê Dashboard (Đã đưa vào đây để bảo mật và đồng bộ)
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admins.dashboard');

    Route::get('/admin', function () {
        return redirect()->route('admins.index');
    });

    // Các Resource quản lý của Admin (Mỗi bảng chỉ khai báo DUY NHẤT 1 lần)
    Route::resource('admins', AdminController::class);
    Route::resource('teachers', TeacherController::class);
    Route::resource('students', StudentController::class);
    Route::resource('student_classes', StudentClassController::class);
    Route::resource('majors', MajorController::class);
    Route::resource('subjects', SubjectController::class);
    Route::resource('school_years', SchoolYearController::class);
    Route::resource('divisions', DivisionController::class);
    Route::resource('division_details', DivisionDetailController::class);
});


/*
|--------------------------------------------------------------------------
| 3. CỤM ROUTE DÀNH CHO GIẢNG VIÊN (TEACHER)
|--------------------------------------------------------------------------
*/
Route::middleware([\App\Http\Middleware\TeacherLogin::class])->group(function () {

    // Giao diện chính của Giảng viên
    Route::get('/teacher/dashboard', [TeacherAuthController::class, 'showDashboard'])->name('teachers.dashboard');

    // Các route xử lý AJAX cập nhật dữ liệu điểm danh
    Route::get('/teacher/get-sessions', [TeacherAuthController::class, 'getSessions'])->name('teacher.getSessions');
    Route::get('/teacher/get-attendance-details/{id}', [TeacherAuthController::class, 'getAttendanceDetails'])->name('teacher.getDetails');
    Route::get('/teacher/get-sessions-stats', [TeacherAuthController::class, 'getSessionsStats'])->name('teacher.getStats');

    // Lưu dữ liệu điểm danh
    Route::post('/teacher/save-attendance', [TeacherController::class, 'saveAttendance'])->name('teacher.saveAttendance');
});


/*
|--------------------------------------------------------------------------
| 4. CỤM ROUTE DÀNH CHO SINH VIÊN (STUDENT)
|--------------------------------------------------------------------------
*/
Route::middleware('student.login')->group(function () {
    Route::get('/student/dashboard', [StudentAuthController::class, 'showDashboard'])->name('students.dashboard');
    Route::get('/student/attendance-results', [StudentAuthController::class, 'attendanceResults'])->name('students.attendance_results');
});


/*
|--------------------------------------------------------------------------
| 5. CÁC ROUTE ĐIỂM DANH VÀ LOGIC PHỤ TRỢ KHÁC
|--------------------------------------------------------------------------
*/
// Logic hiển thị cấu trúc cây điểm danh (Lớp -> Môn -> Buổi)
Route::get('/attendances/class/{class_id}', [AttendanceController::class, 'showSubjects'])->name('attendances.subjects');
Route::get('/attendances/class/{class_id}/subject/{subject_id}', [AttendanceController::class, 'showSessions'])->name('attendances.sessions');

// Các resource nghiệp vụ liên quan
Route::resource('attendances', AttendanceController::class);
Route::resource('attendance_details', AttendanceDetailController::class);

// Thao tác đóng/mở nhanh phân công bằng AJAX
Route::post('/divisions/toggle-status/{id}', function ($id) {
    $closed = session()->get('closed_divisions', []);
    if (in_array($id, $closed)) {
        $closed = array_diff($closed, [$id]);
    } else {
        $closed[] = $id;
    }
    session()->put('closed_divisions', $closed);
    return response()->json(['success' => true]);
})->name('divisions.toggleStatus');
