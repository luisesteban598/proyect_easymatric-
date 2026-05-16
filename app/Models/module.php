<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class module extends Model
{
    use HasFactory;
    public function teacher(){
            return $this->belongsTo('App\Models\Teacher');
    }
    public function courses(){
            return $this->hasMany('App\Models\Course');
    }
    public function enrollments(){
            return $this->hasMany('App\Models\Enrollment');
    }
}
