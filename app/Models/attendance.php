<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class attendance extends Model
{
    protected $table = 'attendances';

    protected $fillable = [
        'division_detail_id', // Thêm cột này để lưu vết buổi học
        'start_time',
        'end_time',
        'attendance_date',
        'teacher_id',
        'subject_id',
        'student_class_id'
    ];

    // Tắt created_at và updated_at
    public $timestamps = false;

    // Quan hệ với bảng giáo viên
    public function teacher()
    {
        return $this->belongsTo(teacher::class, 'teacher_id');
    }

    // Quan hệ với bảng môn học
    public function subject()
    {
        return $this->belongsTo(subject::class, 'subject_id');
    }

    // Quan hệ với bảng lớp học
    public function student_class()
    {
        return $this->belongsTo(student_class::class, 'student_class_id');
    }

    // Quan hệ với bảng chi tiết điểm danh (danh sách sinh viên)
    public function attendance_details()
    {
        return $this->hasMany(attendance_detail::class, 'attendance_id');
    }

    // Quan hệ ngược lại với buổi học chi tiết
    public function division_detail()
    {
        return $this->belongsTo(division_detail::class, 'division_detail_id');
    }
}
