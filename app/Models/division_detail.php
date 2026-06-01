<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class division_detail extends Model
{
    protected $table = 'division_details';

    protected $fillable = [
        'division_date',
        'day_of_week',
        'division_id'
    ];

    // Tắt created_at và updated_at
    public $timestamps = false;
    public function division()
    {
        return $this->belongsTo(Division::class);
    }
}
