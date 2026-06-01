<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class student_class extends Model
{
    protected $table = 'student_classes';

    protected $fillable = [
        'name',
        'major_id',
        'school_year_id'
    ];

    // Tắt created_at và updated_at
    public $timestamps = false;

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function school_year()
    {
        return $this->belongsTo(School_year::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function attendance()
    {
        // Đảm bảo student_class_id là khóa ngoại trong bảng attendances
        return $this->hasMany(attendance::class, 'student_class_id');
    }
}
