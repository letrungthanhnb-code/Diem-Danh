<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class teacher extends Model
{
    protected $table = 'teachers';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'major_id'
    ];

    // Tắt created_at và updated_at
    public $timestamps = false;

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }
}
