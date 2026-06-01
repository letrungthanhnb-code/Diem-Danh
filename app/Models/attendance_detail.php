<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class attendance_detail extends Model
{
    protected $table = 'attendance_details';

    protected $fillable = [
        'note',
        'status',
        'attendance_id',
        'student_id'
    ];

    // Tắt created_at và updated_at
    public $timestamps = false;

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

}
