<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Structure extends Model
{
    protected $fillable = [
        'member_id',
        'position',
        'description',
        'sort_order',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}