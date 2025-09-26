<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title', 'description', 'image', 
        'playstore_link', 'appstore_link', 'web_link',
        'order', 'is_active'
    ];
}
