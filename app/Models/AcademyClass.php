<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademyClass extends Model
{
    protected $fillable = [
        'program_id', 'instructor_id', 'title', 'description', 'skill_level', 'default_capacity', 'duration_minutes', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }
}
