<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        $student = auth()->user()->student;
        $details = ['classSession.academyClass', 'classSession.instructor.user'];

        return view('student.dashboard', [
            'upcoming' => $student->reservations()->upcoming()->with($details)->take(4)->get(),
            'activeReservations' => $student->reservations()->upcoming()
                ->whereRelation('classSession', 'status', 'scheduled')->count(),
            'totalAttended' => $student->attendances()->where('attendances.status', 'present')->count(),
            'recentActivity' => Reservation::where('student_id', $student->id)->with($details)->latest('booked_at')->take(4)->get(),
        ]);
    }
}
