<?php

namespace App\Services;

use App\Models\ClassSession;
use App\Models\Reservation;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class ReservationService
{
    public function bookForStudent(
        int $sessionId,
        Student $student,
        string $type = 'regular'
    ): Reservation {

        return DB::transaction(function () use (
            $sessionId,
            $student,
            $type
        ) {
            $session = ClassSession::query()
                ->lockForUpdate()
                ->findOrFail($sessionId);

            if ($session->status !== 'scheduled') {
                throw ValidationException::withMessages([
                    'session' => 'This class is not available.',
                ]);
            }

            if ($session->starts_at->isPast()) {
                throw ValidationException::withMessages([
                    'session' => 'This class has already started.',
                ]);
            }

            $existing = Reservation::query()
                ->where('class_session_id', $session->id)
                ->where('student_id', $student->id)
                ->lockForUpdate()
                ->first();

            if ($existing && $existing->status === 'confirmed') {
                throw ValidationException::withMessages([
                    'reservation' => 'You have already booked this class.',
                ]);
            }

            $reservedCount = Reservation::query()
                ->where('class_session_id', $session->id)
                ->where('status', 'confirmed')
                ->count();

            if ($reservedCount >= $session->capacity) {
                throw ValidationException::withMessages([
                    'session' => 'This class is fully booked.',
                ]);
            }

            if ($existing) {
                $existing->update([
                    'status' => 'confirmed',
                    'booked_at' => now(),
                    'cancelled_at' => null,
                ]);

                return $existing->refresh();
            }

            return Reservation::create([
                'class_session_id' => $session->id,
                'student_id' => $student->id,
                'booking_reference' => 'BJJ-' .
                    Str::upper(Str::random(12)),
                'booking_type' => $type,
                'status' => 'confirmed',
                'booked_at' => now(),
            ]);
        }, attempts: 3);
    }
}
