<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class rol extends Model
{
    use HasFactory;
        public function system_users(){
            return $this->hasMany('App\Models\SystemUser');
    }
    public function teachers(){
            return $this->hasMany('App\Models\Teacher');
    }
    public function students(){
            return $this->hasMany('App\Models\Student');
    }
}
