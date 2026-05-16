<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class requirement extends Model
{
    use HasFactory;
    public function enrollment(){
            return $this->hasmany('App\Models\enrollment');
    }


}
