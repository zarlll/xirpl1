<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'attendance_number',
        'name',
        'photo',
        'description',
    ];

    public function structures()
    {
        return $this->hasMany(Structure::class);
    }
}