<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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

    /** Clients registered in this class. */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'class_registrations', 'class_id', 'student_id')->withTimestamps();
    }
}
