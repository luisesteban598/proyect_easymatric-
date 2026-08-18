<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'system_user_id',
        'institution_id',
    ];

    public function systemUser(): BelongsTo
    {
        return $this->belongsTo(SystemUser::class);
    }

    public function role(): BelongsTo
    {
        return $this->systemUser()->role();
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
}
