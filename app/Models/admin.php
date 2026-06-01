<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class admin extends Model
{
    protected $fillable = [
        'name',
        'password',
        'email',
        'phone_number'
    ];

    public function divition()
    {
        return $this->hasMany(Division::class);
    }

}
