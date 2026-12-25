<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'class_session_id',
        'student_id',
        'booking_reference',
        'guest_name',
        'guest_email',
        'guest_phone',
        'booking_type',
        'status',
        'booked_at',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'booked_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function classSession(): BelongsTo
    {
        return $this->belongsTo(ClassSession::class);
    }

    /** Booked classes that have not started, soonest first. */
    public function scopeUpcoming(Builder $query): void
    {
        $query->where('status', 'confirmed')
            ->whereHas('classSession', fn ($session) => $session->where('starts_at', '>=', now()))
            ->orderBy($this->startTime());
    }

    /** Booked classes that have started, latest first. */
    public function scopePast(Builder $query): void
    {
        $query->where('status', 'confirmed')
            ->whereHas('classSession', fn ($session) => $session->where('starts_at', '<', now()))
            ->orderByDesc($this->startTime());
    }

    private function startTime(): Builder
    {
        return ClassSession::select('starts_at')->whereColumn('class_sessions.id', 'reservations.class_session_id');
    }
}
