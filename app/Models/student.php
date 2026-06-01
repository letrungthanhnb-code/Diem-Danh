<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    protected $table = 'students';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'gender',
        'address',
        'parent_phone',
        'birthday',
        'student_class_id'
    ];


    // Tắt created_at và updated_at
    public $timestamps = false;

    public function student_class()
    {
        return $this->belongsTo(Student_Class::class);
    }
}
