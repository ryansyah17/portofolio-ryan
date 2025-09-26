<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CV extends Model
{
    use HasFactory;

    protected $table = 'cvs';

    protected $fillable = [
        'personal_info',
        'about_me',
        'work_experiences',
        'educations',
        'organizations',
        'skills',
        'achievements',
        'file_path'
    ];

    protected $casts = [
        'personal_info' => 'array',
        'work_experiences' => 'array',
        'educations' => 'array',
        'organizations' => 'array',
        'skills' => 'array',
        'achievements' => 'array',
    ];
}