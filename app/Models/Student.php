<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'cpf',
        'name',
        'email',
        'birth_date'
    ];
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}
