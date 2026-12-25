<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\Reservation;
use App\Models\Student;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $student = auth()->user()->student;

        // Upcoming reservations with class info
        $upcoming = Reservation::where('student_id', $student->id)
            ->where('status', 'confirmed')
            ->whereHas('classSession', function ($query) {
                $query->where('starts_at', '>=', now());
            })
            ->with(['classSession.academyClass', 'classSession.instructor.user'])
            ->latest('classSession.starts_at')
            ->take(4)
            ->get();

        // Total classes attended (count attendances)
        $totalAttended = $student->attendances()
            ->where('status', 'present')
            ->count();

        // Active reservations count
        $activeReservations = Reservation::where('student_id', $student->id)
            ->where('status', 'confirmed')
            ->count();

        // Recent activity - last 4 reservations (any status)
        $recentActivity = Reservation::where('student_id', $student->id)
            ->with(['classSession.academyClass', 'classSession.instructor.user'])
            ->latest('booked_at')
            ->take(4)
            ->get();

        return view('student.dashboard', compact(
            'upcoming',
            'totalAttended',
            'activeReservations',
            'recentActivity'
        ));
    }
}
