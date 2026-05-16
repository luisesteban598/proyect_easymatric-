<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class teachers extends Model
{
    use HasFactory;
    public function role(){
            return $this->belongsTo('App\Models\Role');
    }
    public function institution(){
            return $this->belongsTo('App\Models\Institution');
    }

    public function modules(){
            return $this->hasMany('App\Models\Module');
    }
    public function courses(){
            return $this->hasMany('App\Models\Course');
    }
}
