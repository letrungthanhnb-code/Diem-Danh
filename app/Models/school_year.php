<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class school_year extends Model
{
    protected $fillable = [
        'name',
        'start_year',
        'end_year'
    ];

    public function student_class()
    {
        return $this->hasMany(Student_class::class);
    }
}
