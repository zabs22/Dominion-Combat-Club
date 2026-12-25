<?php

namespace App\Services;

use App\Models\AcademyClass;
use App\Models\ClassSession;
use App\Models\Reservation;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Registering a client in a class gives them a place in every coming session of it. */
class RegistrationService
{
    public function __construct(private ReservationService $reservations) {}

    /** @param array<int, int|string> $classIds every class the client belongs to from now on */
    public function sync(Student $student, array $classIds): void
    {
        DB::transaction(function () use ($student, $classIds) {
            $changes = $student->classes()->sync($classIds);

            foreach ($this->comingSessions($changes['attached']) as $session) {
                $this->reserve($student, $session);
            }

            $student->reservations()
                ->where('status', 'confirmed')
                ->where('booking_type', 'regular')
                ->whereIn('class_session_id', $this->comingSessions($changes['detached'])->modelKeys())
                ->update(['status' => 'cancelled', 'cancelled_at' => now(), 'cancellation_reason' => 'Taken off the class by the academy']);
        });
    }

    /** Gives everyone registered in the class a place in a newly scheduled session. */
    public function fill(ClassSession $session): void
    {
        Reservation::insert($session->academyClass->students()->pluck('students.id')->map(fn ($id) => [
            'class_session_id' => $session->id,
            'student_id' => $id,
            'booking_reference' => 'BJJ-'.Str::upper(Str::random(12)),
            'booking_type' => 'regular',
            'status' => 'confirmed',
            'booked_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ])->all());
    }

    private function comingSessions(array $classIds)
    {
        return ClassSession::with('academyClass')
            ->whereIn('class_id', $classIds)
            ->where('status', 'scheduled')
            ->where('starts_at', '>', now())
            ->orderBy('starts_at')
            ->get();
    }

    private function reserve(Student $student, ClassSession $session): void
    {
        if ($session->confirmedReservations()->where('student_id', $student->id)->exists()) {
            return;
        }

        if (! $session->availableSeats()) {
            $when = $session->starts_at->timezone('Africa/Addis_Ababa')->format('l j F, g:i A');
            throw ValidationException::withMessages([
                'classes' => "{$session->academyClass->title} is full on {$when}. Add places to it on the schedule first.",
            ]);
        }

        $this->reservations->bookForStudent($session->id, $student);
    }
}
