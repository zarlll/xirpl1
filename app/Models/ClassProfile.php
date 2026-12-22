<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassProfile extends Model
{
    protected $fillable = [
        'class_name',
        'major',
        'description',
        'history',
        'vision',
        'mission',
        'motto',
        'homeroom_teacher',
    ];
}