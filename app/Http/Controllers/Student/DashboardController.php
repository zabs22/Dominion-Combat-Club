<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;

/** The client's one page. They can look, and the academy makes the changes. */
class DashboardController extends Controller
{
    public function index()
    {
        $student = auth()->user()->student;

        return view('student.dashboard', [
            'classes' => $student->classes()->with(['program', 'instructor.user'])->orderBy('title')->get(),
            'upcoming' => $student->reservations()->upcoming()
                ->with(['classSession.academyClass', 'classSession.instructor.user'])
                ->simplePaginate(10)->fragment('schedule'),
            'payments' => $student->payments()->get(),
        ]);
    }
}
