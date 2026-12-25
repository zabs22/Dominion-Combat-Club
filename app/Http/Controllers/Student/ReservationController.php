<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservationRequest;
use App\Services\ReservationService;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function index()
    {
        $mine = fn () => auth()->user()->student->reservations()
            ->with(['classSession.academyClass', 'classSession.instructor.user']);

        return view('student.reservations', [
            'upcoming' => $mine()->upcoming()->get(),
            'past' => $mine()->past()->take(10)->get(),
            'cancelled' => $mine()->where('status', 'cancelled')->latest('cancelled_at')->take(10)->get(),
        ]);
    }

    public function store(StoreReservationRequest $request, ReservationService $reservations)
    {
        $target = redirect()->route('student.reservations.index');

        try {
            $reservations->bookForStudent($request->integer('class_session_id'), $request->user()->student);
        } catch (ValidationException $error) {
            return $target->withErrors($error->errors());
        }

        return $target->with('success', 'Your class is booked.');
    }

    public function cancel(int $reservation)
    {
        auth()->user()->student->reservations()->upcoming()->findOrFail($reservation)->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => 'Cancelled by student',
        ]);

        return back()->with('success', 'Your booking is cancelled.');
    }
}
