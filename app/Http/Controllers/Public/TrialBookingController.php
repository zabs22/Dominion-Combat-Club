<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\Program;
use App\Models\Reservation;
use App\Models\Student;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TrialBookingController extends Controller
{
    public function create()
    {
        if ($this->isMember()) {
            return $this->toMyClasses();
        }

        $programs = Program::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $sessions = ClassSession::with(['academyClass', 'instructor.user'])
            ->where('starts_at', '>=', now())
            ->where('status', 'scheduled')
            ->orderBy('starts_at')
            ->limit(20)
            ->get();

        return view('trial.create', compact('programs', 'sessions'));
    }

    public function store(Request $request, ReservationService $reservationService)
    {
        if ($this->isMember()) {
            return $this->toMyClasses();
        }

        $isAuthenticated = Auth::check() && Auth::user()->student;

        $rules = [
            'class_session_id' => ['required', 'exists:class_sessions,id'],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'experience_level' => ['nullable', 'string', 'max:50'],
            'additional_notes' => ['nullable', 'string', 'max:1000'],
        ];

        if (! $isAuthenticated) {
            $rules['guest_terms'] = ['required', 'accepted'];
        }

        $validated = $request->validate($rules);

        $session = ClassSession::with('academyClass')
            ->lockForUpdate()
            ->findOrFail($validated['class_session_id']);

        if ($session->status !== 'scheduled') {
            throw ValidationException::withMessages([
                'class_session_id' => 'This class is not available for booking.',
            ]);
        }

        if ($session->starts_at->isPast()) {
            throw ValidationException::withMessages([
                'class_session_id' => 'This class has already started.',
            ]);
        }

        $availableSeats = $session->availableSeats();
        if ($availableSeats <= 0) {
            throw ValidationException::withMessages([
                'class_session_id' => 'This class is fully booked.',
            ]);
        }

        // Check for duplicate booking by authenticated student
        if ($isAuthenticated) {
            $existing = Reservation::where('class_session_id', $session->id)
                ->where('student_id', Auth::user()->student->id)
                ->where('status', 'confirmed')
                ->first();

            if ($existing) {
                throw ValidationException::withMessages([
                    'class_session_id' => 'You have already booked this class.',
                ]);
            }
        }

        $data = [
            'class_session_id' => $session->id,
            'booking_type' => 'trial',
            'status' => 'confirmed',
            'booked_at' => now(),
        ];

        if ($isAuthenticated) {
            $student = Auth::user()->student;
            $reservation = $reservationService->bookForStudent(
                $session->id,
                $student,
                'trial'
            );
        } else {
            $data['guest_name'] = $validated['full_name'];
            $data['guest_email'] = $validated['email'];
            $data['guest_phone'] = $validated['phone'];
            $data['student_id'] = null;
            $data['booking_reference'] = 'BJJ-'.Str::upper(Str::random(12));

            $reservation = Reservation::create($data);
        }

        return redirect()
            ->route('trial.success', $reservation->id)
            ->with('success', 'Your trial class has been booked successfully!');
    }

    public function success(Reservation $reservation)
    {
        $reservation->load('classSession.academyClass');

        return view('trial.success', compact('reservation'));
    }

    /** Free trials are for newcomers, not for clients already registered in a class. */
    private function isMember(): bool
    {
        return (bool) Auth::user()?->student?->classes()->exists();
    }

    private function toMyClasses()
    {
        return redirect()->route('student.dashboard')
            ->with('success', 'Free trials are for new visitors. You are already registered in a class.');
    }
}
