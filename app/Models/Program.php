<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    public function academyClasses(): HasMany
    {
        return $this->hasMany(AcademyClass::class, 'program_id');
    }
}
