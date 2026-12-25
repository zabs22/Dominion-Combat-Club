<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Instructor extends Model
{
    protected $fillable = [
        'belt_rank', 'years_experience', 'specialization', 'biography', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    /** Coach names by id, for select boxes. */
    public static function options(): array
    {
        return self::with('user')->where('is_active', true)->get()->sortBy('user.name')->pluck('user.name', 'id')->all();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
