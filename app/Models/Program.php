<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    protected $fillable = [
        'name', 'description', 'audience', 'minimum_age', 'maximum_age', 'sort_order', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function academyClasses(): HasMany
    {
        return $this->hasMany(AcademyClass::class, 'program_id');
    }

    public function ageLabel(): string
    {
        return match (true) {
            $this->minimum_age && $this->maximum_age => "Ages {$this->minimum_age} to {$this->maximum_age}",
            (bool) $this->minimum_age => "Ages {$this->minimum_age} and up",
            (bool) $this->maximum_age => "Up to age {$this->maximum_age}",
            default => 'All ages',
        };
    }
}
