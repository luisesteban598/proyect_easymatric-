<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guardian extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'second_name',
        'first_surname',
        'second_surname',
        'document',
        'phone',
        'email',
    ];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
}
