<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Instructor extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
