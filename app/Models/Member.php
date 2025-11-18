<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    /**
     * Mass-assignable columns for members.
     */
    protected $fillable = [
        'name',
    ];
}
