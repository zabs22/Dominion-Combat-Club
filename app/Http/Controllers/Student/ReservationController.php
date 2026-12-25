<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\ClassSession;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $student = auth()->user()->student;

        $upcoming = Reservation::where('student_id', $student->id)
            ->where('status', 'confirmed')
            ->whereHas('classSession', function ($query) {
                $query->where('starts_at', '>=', now());
            })
            ->with(['classSession.academyClass', 'classSession.instructor.user'])
            ->latest('classSession.starts_at')
            ->get();

        $past = Reservation::where('student_id', $student->id)
            ->where('status', 'confirmed')
            ->whereHas('classSession', function ($query) {
                $query->where('starts_at', '<', now());
            })
            ->with(['classSession.academyClass', 'classSession.instructor.user'])
            ->latest('classSession.starts_at')
            ->take(10)
            ->get();

        $cancelled = Reservation::where('student_id', $student->id)
            ->where('status', 'cancelled')
            ->latest('cancelled_at')
            ->take(10)
            ->get();

        return view('student.reservations', compact('upcoming', 'past', 'cancelled'));
    }

    public function cancel($id)
    {
        $student = auth()->user()->student;
        $reservation = Reservation::where('id', $id)
            ->where('student_id', $student->id)
            ->firstOrFail();

        $reservation->status = 'cancelled';
        $reservation->cancelled_at = now();
        $reservation->cancellation_reason = 'Cancelled by student';
        $reservation->save();

        return back()->with('success', 'Reservation cancelled successfully.');
    }
}
