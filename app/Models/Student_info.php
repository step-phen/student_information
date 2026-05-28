<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student_info extends Model
{
    protected $table = "Student_infos";
    protected $fillable = [
        'name',
        'student_id',
        'birthday',
        'email',
    ];
}

