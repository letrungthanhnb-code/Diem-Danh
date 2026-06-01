<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class subject extends Model
{
    protected $table = 'subjects';

    protected $fillable = [
        'name',
        'duration',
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
