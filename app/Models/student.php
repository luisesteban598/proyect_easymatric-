<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    use HasFactory;
    public function role(){
            return $this->belongsTo('App\Models\Role');
    }
    public function institution(){
            return $this->belongsTo('App\Models\Institution');
    }
    public function grades(){
            return $this->hasMany('App\Models\Grade');
    }
    public function enrollments(){
            return $this->hasMany('App\Models\Enrollment');
    }
    public function guardian(){
            return $this->belongsTo('App\Models\guardian');
    }
}
