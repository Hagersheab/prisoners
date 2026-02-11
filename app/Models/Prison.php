<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prison extends Model
{
    protected $fillable = [
        'name',
        'region',
        'Number_region',
        'Number_of_prisoner',
    ];
}
