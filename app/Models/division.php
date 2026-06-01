<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class division extends Model
{
    protected $table = 'divisions';

    protected $fillable = [
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'admin_id',
        'teacher_id',
        'subject_id',
        'student_class_id'
    ];

    // Tắt created_at và updated_at nếu bảng divisions không có 2 cột này
    public $timestamps = false;

    /**
     * BOOTED METHOD - Xử lý xóa tự động
     */
    protected static function booted()
    {
        static::deleting(function ($division) {
            // Khi xóa Division, tự động tìm và xóa tất cả Division_Detail liên quan
            DB::table('division_details')
                ->where('division_id', $division->id)
                ->delete();
        });
    }

    // Các mối quan hệ (Relationships)
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function student_class()
    {
        return $this->belongsTo(Student_Class::class);
    }

    /**
     * Sửa lại: Một Division có NHIỀU Division_Detail (hasMany)
     */
    public function division_details()
    {
        return $this->hasMany(Division_Detail::class, 'division_id');
    }
}
