<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class major extends Model
{
    protected $fillable = [
        'name'
    ];

    public function teacher()
    {
        return $this->hasMany(Teacher::class);
    }
    public function student_class()
    {
        return $this->hasMany(Student_class::class);
    }
}
